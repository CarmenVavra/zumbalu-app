<?php

namespace Tests\Feature;

use App\Enums\PointType;
use App\Models\User;
use App\Models\WorkoutSession;
use App\Services\RewardCalculatorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class RewardCalculatorServiceTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private RewardCalculatorService $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-03 18:00:00'); // Thursday
        $this->user = User::factory()->create();
        $this->calculator = app(RewardCalculatorService::class);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function finished(int $minutes, string $endedAt): WorkoutSession
    {
        $end = Carbon::parse($endedAt);

        return WorkoutSession::factory()->for($this->user)->create([
            'active_seconds' => $minutes * 60,
            'started_at' => $end->copy()->subMinutes($minutes),
            'ended_at' => $end,
        ]);
    }

    public function test_first_session_gets_minute_points_and_welcome_bonus(): void
    {
        $session = $this->finished(5, '2026-12-03 18:00');

        $breakdown = $this->calculator->breakdown($session);

        $this->assertSame([25, 20], array_column($breakdown, 'points'));
        $this->assertSame(PointType::Earn, $breakdown[0]['type']);
        $this->assertSame('5 aktive Minuten', $breakdown[0]['reason']);
    }

    public function test_progression_bonus_per_extra_minute(): void
    {
        $this->finished(11, '2026-11-25 18:00'); // previous week
        $session = $this->finished(14, '2026-12-03 18:00');

        $breakdown = $this->calculator->breakdown($session);

        $this->assertSame(70, $breakdown[0]['points']);
        $this->assertSame(30, $breakdown[1]['points']);
        $this->assertSame('Steigerungsbonus (+3 Min.)', $breakdown[1]['reason']);
        $this->assertCount(2, $breakdown);
    }

    public function test_progression_bonus_is_capped(): void
    {
        $this->finished(5, '2026-11-25 18:00');
        $session = $this->finished(20, '2026-12-03 18:00');

        $bonus = collect($this->calculator->breakdown($session))->firstWhere('type', PointType::Bonus);

        $this->assertSame(50, $bonus['points']);
    }

    public function test_shorter_session_is_never_penalised(): void
    {
        $this->finished(14, '2026-11-25 18:00');
        $session = $this->finished(8, '2026-12-03 18:00');

        $breakdown = $this->calculator->breakdown($session);

        $this->assertSame([40], array_column($breakdown, 'points'));
        $this->assertTrue(collect($breakdown)->every(fn ($item) => $item['points'] > 0));
    }

    public function test_weekly_rhythm_bonus_grows_with_training_days(): void
    {
        $this->finished(10, '2026-11-30 18:00'); // Monday
        $second = $this->finished(10, '2026-12-01 18:00'); // Tuesday
        $third = $this->finished(10, '2026-12-03 18:00'); // Thursday

        $this->assertContains('Wochenrhythmus (2. Tag)', array_column($this->calculator->breakdown($second), 'reason'));

        $rhythm = collect($this->calculator->breakdown($third))->firstWhere('reason', 'Wochenrhythmus (3. Tag)');
        $this->assertSame(40, $rhythm['points']);
    }

    public function test_second_session_on_the_same_day_gets_no_rhythm_bonus(): void
    {
        $this->finished(10, '2026-12-01 18:00');
        $this->finished(10, '2026-12-03 09:00');
        $again = $this->finished(10, '2026-12-03 18:00');

        $reasons = array_column($this->calculator->breakdown($again), 'reason');

        $this->assertEmpty(array_filter($reasons, fn ($r) => str_starts_with($r, 'Wochenrhythmus')));
    }

    public function test_sessions_under_one_minute_earn_nothing(): void
    {
        $session = WorkoutSession::factory()->for($this->user)->create(['active_seconds' => 45]);

        $this->assertSame([], $this->calculator->breakdown($session));
        $this->assertSame(0, $this->calculator->award($session));
    }

    public function test_award_books_ledger_entries_once(): void
    {
        $session = $this->finished(10, '2026-12-03 18:00');

        $first = $this->calculator->award($session);
        $second = $this->calculator->award($session->fresh());

        $this->assertSame(70, $first);
        $this->assertSame(70, $second);
        $this->assertSame(70, $this->user->pointBalance());
        $this->assertDatabaseCount('point_transactions', 2);
    }
}
