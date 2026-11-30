<?php

namespace Tests\Feature;

use App\Enums\Mood;
use App\Enums\SessionStatus;
use App\Models\DvdVideo;
use App\Models\User;
use App\Models\WorkoutSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class WorkoutSessionTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-03 18:00:00');
        $this->user = User::factory()->create();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function start(array $data = []): WorkoutSession
    {
        $this->actingAs($this->user)->post(route('sessions.store'), $data)->assertRedirect(route('timer'));

        return $this->user->workoutSessions()->latest('id')->firstOrFail();
    }

    public function test_timer_setup_page_lists_videos(): void
    {
        DvdVideo::factory()->for($this->user)->create(['title' => 'Salsa Party']);

        $this->actingAs($this->user)
            ->get(route('timer', ['video' => 999]))
            ->assertOk()
            ->assertSee('Freies Training')
            ->assertSee('Salsa Party');
    }

    public function test_session_can_be_started_with_video_target_and_mood(): void
    {
        $video = DvdVideo::factory()->for($this->user)->create(['title' => 'Salsa Party']);

        $session = $this->start(['dvd_video_id' => $video->id, 'target_minutes' => 14, 'mood_before' => 'high_energy']);

        $this->assertSame(SessionStatus::Running, $session->status);
        $this->assertSame(14, $session->target_minutes);
        $this->assertSame(Mood::HighEnergy, $session->mood_before);
        $this->assertSame('Salsa Party', $session->video_title);

        $this->actingAs($this->user)->get(route('timer'))
            ->assertOk()
            ->assertSee('Session beenden')
            ->assertSee('Salsa Party');
    }

    public function test_free_timer_without_video(): void
    {
        $session = $this->start();

        $this->assertNull($session->dvd_video_id);
        $this->assertSame('Freies Training', $session->displayTitle());
    }

    public function test_cannot_start_with_a_foreign_video(): void
    {
        $foreign = DvdVideo::factory()->create();

        $this->actingAs($this->user)
            ->post(route('sessions.store'), ['dvd_video_id' => $foreign->id])
            ->assertSessionHasErrors('dvd_video_id');
    }

    public function test_starting_again_reuses_the_open_session(): void
    {
        $first = $this->start(['target_minutes' => 10]);
        $this->start(['target_minutes' => 20]);

        $this->assertSame(1, $this->user->workoutSessions()->count());
        $this->assertSame(10, $first->fresh()->target_minutes);
    }

    public function test_pause_and_resume_track_active_and_paused_time_separately(): void
    {
        $session = $this->start(['target_minutes' => 14]);

        $this->travel(5)->minutes();
        $this->actingAs($this->user)
            ->postJson(route('sessions.pause', $session))
            ->assertOk()
            ->assertJsonPath('data.status', 'paused')
            ->assertJsonPath('data.active_seconds', 300);

        $this->travel(2)->minutes();
        $this->actingAs($this->user)
            ->postJson(route('sessions.resume', $session))
            ->assertOk()
            ->assertJsonPath('data.status', 'running')
            ->assertJsonPath('data.paused_seconds', 120);

        $this->travel(3)->minutes();
        $this->actingAs($this->user)->post(route('sessions.finish', $session))
            ->assertRedirect(route('sessions.show', $session));

        $session->refresh();
        $this->assertSame(SessionStatus::Finished, $session->status);
        $this->assertSame(480, $session->active_seconds);
        $this->assertSame(120, $session->paused_seconds);
        $this->assertNotNull($session->ended_at);
    }

    public function test_reload_keeps_running_time_based_on_timestamps(): void
    {
        $session = $this->start();
        $this->travel(90)->seconds();

        $this->actingAs($this->user)->get(route('timer'))->assertOk();
        $this->assertSame(90, $session->fresh()->currentActiveSeconds());
    }

    public function test_finishing_awards_points_and_shows_summary(): void
    {
        WorkoutSession::factory()->for($this->user)->minutes(11, 2)->create();
        $session = $this->start(['target_minutes' => 14]);
        $this->travel(14)->minutes();

        $this->actingAs($this->user)->post(route('sessions.finish', $session));

        // 14 × 5 = 70, progression +3 min × 10 = 30, 2nd training day this week = 20
        $this->assertSame(120, $session->fresh()->points_awarded);
        $this->assertSame(120, $this->user->pointBalance());

        $this->actingAs($this->user)->get(route('sessions.show', $session))
            ->assertOk()
            ->assertSee('Geschafft!')
            ->assertSee('+3 Minuten mehr als beim letzten Mal!')
            ->assertSee('Neue Bestmarke')
            ->assertSee('+120 Pkt.');
    }

    public function test_finishing_twice_does_not_double_book_points(): void
    {
        $session = $this->start();
        $this->travel(10)->minutes();

        $this->actingAs($this->user)->post(route('sessions.finish', $session));
        $this->actingAs($this->user)->post(route('sessions.finish', $session));

        $this->assertSame($session->fresh()->points_awarded, $this->user->pointBalance());
    }

    public function test_mood_after_can_be_saved(): void
    {
        $session = $this->start();
        $this->travel(5)->minutes();
        $this->actingAs($this->user)->post(route('sessions.finish', $session));

        $this->actingAs($this->user)
            ->patchJson(route('sessions.mood', $session), ['mood_after' => 4])
            ->assertOk()
            ->assertJsonPath('data.mood_after', 4);

        $this->actingAs($this->user)
            ->patchJson(route('sessions.mood', $session), ['mood_after' => 9])
            ->assertUnprocessable();
    }

    public function test_open_session_can_be_discarded_without_points(): void
    {
        $session = $this->start();

        $this->actingAs($this->user)->delete(route('sessions.destroy', $session))
            ->assertRedirect(route('today'));

        $this->assertModelMissing($session);
        $this->assertSame(0, $this->user->pointBalance());
    }

    public function test_other_users_cannot_control_a_session(): void
    {
        $session = $this->start();
        $intruder = User::factory()->create();

        $this->actingAs($intruder)->postJson(route('sessions.pause', $session))->assertForbidden();
        $this->actingAs($intruder)->post(route('sessions.finish', $session))->assertForbidden();
        $this->actingAs($intruder)->get(route('sessions.show', $session))->assertForbidden();
    }

    public function test_summary_of_open_session_redirects_to_timer(): void
    {
        $session = $this->start();

        $this->actingAs($this->user)->get(route('sessions.show', $session))->assertRedirect(route('timer'));
    }
}
