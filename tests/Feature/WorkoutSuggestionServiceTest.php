<?php

namespace Tests\Feature;

use App\Enums\Difficulty;
use App\Enums\Mood;
use App\Models\DvdVideo;
use App\Models\User;
use App\Models\WorkoutSession;
use App\Services\WorkoutSuggestionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class WorkoutSuggestionServiceTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private WorkoutSuggestionService $service;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-03 18:00:00'); // Thursday
        $this->user = User::factory()->create();
        $this->service = app(WorkoutSuggestionService::class);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function danced(int $minutes, int $daysAgo, ?int $target = null, ?DvdVideo $video = null): WorkoutSession
    {
        return WorkoutSession::factory()->for($this->user)->minutes($minutes, $daysAgo)->create([
            'target_minutes' => $target,
            'dvd_video_id' => $video?->id,
        ]);
    }

    public function test_first_session_is_short_and_mood_dependent(): void
    {
        $this->assertSame(5, $this->service->suggestDuration($this->user, Mood::LowEnergy)->targetMinutes);
        $this->assertSame(8, $this->service->suggestDuration($this->user, Mood::Balanced)->targetMinutes);

        $high = $this->service->suggestDuration($this->user, Mood::HighEnergy);
        $this->assertSame(10, $high->targetMinutes);
        $this->assertTrue($high->isFirstSession);
    }

    public function test_high_energy_adds_three_minutes_after_a_smooth_session(): void
    {
        $this->danced(10, 3);
        $this->danced(11, 1, target: 11);

        $duration = $this->service->suggestDuration($this->user, Mood::HighEnergy);

        $this->assertSame(14, $duration->targetMinutes);
        $this->assertSame(11, $duration->lastMinutes);
        $this->assertStringContainsString('11 → 14 Min. (+3 Min.)', $duration->reason);
    }

    public function test_balanced_mood_adds_two_minutes(): void
    {
        $this->danced(11, 1, target: 11);

        $this->assertSame(13, $this->service->suggestDuration($this->user, Mood::Balanced)->targetMinutes);
    }

    public function test_progression_is_smaller_when_last_session_fell_short_of_target(): void
    {
        $this->danced(12, 5);
        $this->danced(9, 1, target: 14);

        $this->assertSame(10, $this->service->suggestDuration($this->user, Mood::HighEnergy)->targetMinutes);
        $this->assertSame(9, $this->service->suggestDuration($this->user, Mood::Balanced)->targetMinutes);
    }

    public function test_progression_is_capped_relative_to_personal_best(): void
    {
        // Last session equals the best (10) – the next target never exceeds best + 3.
        $this->danced(10, 1);

        $this->assertLessThanOrEqual(13, $this->service->suggestDuration($this->user, Mood::HighEnergy)->targetMinutes);
    }

    public function test_long_sessions_are_capped_at_sixty_minutes(): void
    {
        $this->danced(59, 1);

        $this->assertSame(60, $this->service->suggestDuration($this->user, Mood::HighEnergy)->targetMinutes);
    }

    public function test_low_energy_keeps_it_gentle(): void
    {
        $this->danced(11, 1);

        $duration = $this->service->suggestDuration($this->user, Mood::LowEnergy);

        $this->assertSame(8, $duration->targetMinutes);
        $this->assertStringContainsString('leichter', $duration->reason);
    }

    public function test_low_energy_never_goes_below_five_minutes(): void
    {
        $this->danced(3, 1);

        $this->assertSame(5, $this->service->suggestDuration($this->user, Mood::LowEnergy)->targetMinutes);
    }

    public function test_returning_after_a_longer_pause_is_welcoming(): void
    {
        $this->danced(14, 10);

        $duration = $this->service->suggestDuration($this->user, Mood::HighEnergy);

        $this->assertTrue($duration->isReturning);
        $this->assertSame(10, $duration->targetMinutes);
        $this->assertTrue($this->service->userIsReturning($this->user));
    }

    public function test_video_matches_mood_difficulty(): void
    {
        DvdVideo::factory()->for($this->user)->difficulty(Difficulty::Easy)->create(['title' => 'Warm-up']);
        DvdVideo::factory()->for($this->user)->difficulty(Difficulty::Power)->create(['title' => 'Burn']);

        $this->assertSame('Warm-up', $this->service->suggest($this->user, Mood::LowEnergy)->video?->title);
        $this->assertSame('Burn', $this->service->suggest($this->user, Mood::HighEnergy)->video?->title);
    }

    public function test_video_avoids_repeating_the_last_track_when_alternatives_exist(): void
    {
        $salsa = DvdVideo::factory()->for($this->user)->difficulty(Difficulty::Medium)->create(['title' => 'Salsa']);
        DvdVideo::factory()->for($this->user)->difficulty(Difficulty::Medium)->create(['title' => 'Merengue']);
        $this->danced(10, 1, video: $salsa);

        $suggestion = $this->service->suggest($this->user, Mood::Balanced);

        $this->assertSame('Merengue', $suggestion->video?->title);
        $this->assertContains('Abwechslung: noch nie getanzt – Zeit für was Neues', $suggestion->reasons);
    }

    public function test_least_recently_danced_video_is_preferred(): void
    {
        $a = DvdVideo::factory()->for($this->user)->difficulty(Difficulty::Medium)->create(['title' => 'A']);
        $b = DvdVideo::factory()->for($this->user)->difficulty(Difficulty::Medium)->create(['title' => 'B']);
        $c = DvdVideo::factory()->for($this->user)->difficulty(Difficulty::Medium)->create(['title' => 'C']);
        $this->danced(8, 9, video: $b);
        $this->danced(8, 6, video: $a);
        $this->danced(8, 1, video: $c);

        $suggestion = $this->service->suggest($this->user, Mood::Balanced);

        $this->assertSame('B', $suggestion->video?->title);
        $this->assertContains('Abwechslung: seit 9 Tagen nicht getanzt', $suggestion->reasons);
    }

    public function test_other_suggestion_cycles_through_candidates(): void
    {
        DvdVideo::factory()->for($this->user)->difficulty(Difficulty::Medium)->count(3)->create();

        $first = $this->service->suggest($this->user, Mood::Balanced, 0);
        $second = $this->service->suggest($this->user, Mood::Balanced, $first->nextOffset());
        $wrapped = $this->service->suggest($this->user, Mood::Balanced, 3);

        $this->assertNotSame($first->video?->id, $second->video?->id);
        $this->assertSame($first->video?->id, $wrapped->video?->id);
        $this->assertTrue($first->hasAlternatives());
    }

    public function test_archived_and_foreign_videos_are_never_suggested(): void
    {
        DvdVideo::factory()->for($this->user)->create(['is_active' => false]);
        DvdVideo::factory()->create();

        $suggestion = $this->service->suggest($this->user, Mood::Balanced);

        $this->assertNull($suggestion->video);
        $this->assertSame(0, $suggestion->candidateCount);
    }
}
