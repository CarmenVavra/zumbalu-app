<?php

namespace Tests\Feature;

use App\Enums\Difficulty;
use App\Models\DvdVideo;
use App\Models\User;
use App\Models\WorkoutSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DvdVideoTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_catalog_lists_only_own_videos(): void
    {
        DvdVideo::factory()->for($this->user)->create(['title' => 'Salsa Party']);
        DvdVideo::factory()->create(['title' => 'Fremdes Video']);

        $this->actingAs($this->user)
            ->get(route('dvds.index'))
            ->assertOk()
            ->assertSee('Salsa Party')
            ->assertDontSee('Fremdes Video');
    }

    public function test_empty_catalog_shows_friendly_empty_state(): void
    {
        $this->actingAs($this->user)
            ->get(route('dvds.index'))
            ->assertSee('Leg dein erstes Video an – eine DVD, ein Track, fertig.');
    }

    public function test_user_can_create_a_video(): void
    {
        $this->actingAs($this->user)
            ->get(route('dvds.create'))
            ->assertOk()
            ->assertSee('Video hinzufügen');

        $this->actingAs($this->user)
            ->post(route('dvds.store'), [
                'title' => 'Merengue Mix',
                'dvd_label' => 'DVD 1 – Track 5',
                'description' => 'Viel Schwung',
                'difficulty' => 'medium',
                'estimated_minutes' => 15,
                'notes' => 'Hüfte nicht vergessen',
            ])
            ->assertRedirect(route('dvds.index'));

        $this->assertDatabaseHas('dvd_videos', [
            'user_id' => $this->user->id,
            'title' => 'Merengue Mix',
            'difficulty' => 'medium',
            'estimated_minutes' => 15,
        ]);
    }

    public function test_estimated_minutes_is_optional(): void
    {
        $this->actingAs($this->user)
            ->post(route('dvds.store'), [
                'title' => 'Ohne Dauer',
                'dvd_label' => 'DVD 2',
                'difficulty' => 'easy',
                'estimated_minutes' => '',
            ])
            ->assertSessionHasNoErrors();

        $this->assertNull(DvdVideo::first()->estimated_minutes);
    }

    public function test_store_validates_input(): void
    {
        $this->actingAs($this->user)
            ->post(route('dvds.store'), ['title' => '', 'dvd_label' => '', 'difficulty' => 'extrem', 'estimated_minutes' => 999])
            ->assertSessionHasErrors(['title', 'dvd_label', 'difficulty', 'estimated_minutes']);
    }

    public function test_user_can_update_own_video(): void
    {
        $video = DvdVideo::factory()->for($this->user)->create();

        $this->actingAs($this->user)
            ->get(route('dvds.edit', $video))
            ->assertOk()
            ->assertSee('Video bearbeiten');

        $this->actingAs($this->user)
            ->put(route('dvds.update', $video), [
                'title' => 'Neuer Titel',
                'dvd_label' => 'DVD 3 – Track 1',
                'difficulty' => 'power',
                'estimated_minutes' => 20,
            ])
            ->assertRedirect(route('dvds.index'));

        $this->assertSame('Neuer Titel', $video->fresh()->title);
        $this->assertSame(Difficulty::Power, $video->fresh()->difficulty);
    }

    public function test_user_cannot_touch_videos_of_others(): void
    {
        $foreign = DvdVideo::factory()->create();
        $payload = ['title' => 'Hack', 'dvd_label' => 'X', 'difficulty' => 'easy'];

        $this->actingAs($this->user)->get(route('dvds.edit', $foreign))->assertForbidden();
        $this->actingAs($this->user)->put(route('dvds.update', $foreign), $payload)->assertForbidden();
        $this->actingAs($this->user)->delete(route('dvds.destroy', $foreign))->assertForbidden();
        $this->assertNotSame('Hack', $foreign->fresh()->title);
    }

    public function test_deleting_a_video_keeps_session_history(): void
    {
        $video = DvdVideo::factory()->for($this->user)->create(['title' => 'Salsa Party']);
        WorkoutSession::factory()->for($this->user)->minutes(10)->create(['dvd_video_id' => $video->id, 'video_title' => 'Salsa Party']);

        $this->actingAs($this->user)
            ->delete(route('dvds.destroy', $video))
            ->assertRedirect(route('dvds.index'));

        $this->assertSoftDeleted($video);
        $this->assertDatabaseCount('workout_sessions', 1);

        $this->actingAs($this->user)
            ->get(route('progress'))
            ->assertSee('Salsa Party');
    }

    public function test_catalog_can_be_filtered_by_difficulty(): void
    {
        DvdVideo::factory()->for($this->user)->difficulty(Difficulty::Easy)->create(['title' => 'Warm-up Flow']);
        DvdVideo::factory()->for($this->user)->difficulty(Difficulty::Power)->create(['title' => 'Reggaeton Burn']);

        $this->actingAs($this->user)
            ->get(route('dvds.index', ['difficulty' => 'easy']))
            ->assertSee('Warm-up Flow')
            ->assertDontSee('Reggaeton Burn');
    }

    public function test_catalog_can_be_searched_by_title_label_and_notes(): void
    {
        DvdVideo::factory()->for($this->user)->create(['title' => 'Salsa Party', 'dvd_label' => 'DVD 1', 'notes' => null]);
        DvdVideo::factory()->for($this->user)->create(['title' => 'Cumbia', 'dvd_label' => 'DVD 7', 'notes' => 'Wasser bereitstellen']);

        $this->actingAs($this->user)->get(route('dvds.index', ['q' => 'salsa']))
            ->assertSee('Salsa Party')->assertDontSee('Cumbia');
        $this->actingAs($this->user)->get(route('dvds.index', ['q' => 'DVD 7']))
            ->assertSee('Cumbia')->assertDontSee('Salsa Party');
        $this->actingAs($this->user)->get(route('dvds.index', ['q' => 'Wasser']))
            ->assertSee('Cumbia')->assertDontSee('Salsa Party');
    }

    public function test_catalog_can_be_sorted_by_most_danced_and_title(): void
    {
        $rarely = DvdVideo::factory()->for($this->user)->create(['title' => 'A selten']);
        $often = DvdVideo::factory()->for($this->user)->create(['title' => 'Z oft']);
        WorkoutSession::factory()->for($this->user)->count(3)->create(['dvd_video_id' => $often->id]);
        WorkoutSession::factory()->for($this->user)->create(['dvd_video_id' => $rarely->id]);

        $this->actingAs($this->user)->get(route('dvds.index', ['sort' => 'most']))
            ->assertSeeInOrder(['Z oft', 'A selten']);
        $this->actingAs($this->user)->get(route('dvds.index', ['sort' => 'title']))
            ->assertSeeInOrder(['A selten', 'Z oft']);
    }

    public function test_invalid_sort_is_rejected(): void
    {
        $this->actingAs($this->user)
            ->get(route('dvds.index', ['sort' => 'drop table']))
            ->assertSessionHasErrors('sort');
    }
}
