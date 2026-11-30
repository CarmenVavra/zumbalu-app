<?php

namespace App\Services;

use App\Enums\PointType;
use App\Models\PointTransaction;
use App\Models\WorkoutSession;
use Illuminate\Support\Carbon;

/**
 * Calculates and books points for a finished workout session.
 *
 *  - 5 Pkt. per active minute
 *  - Steigerungsbonus: 10 Pkt. per minute more than last time (max. 5 Min. counted)
 *  - Wochenrhythmus: 2nd training day of the week +20, 3rd and later +40
 *  - Erste Session ever: +20 welcome bonus
 *
 * Points are never deducted for missed days.
 */
class RewardCalculatorService
{
    public const POINTS_PER_MINUTE = 5;

    public const PROGRESSION_POINTS_PER_MINUTE = 10;

    public const PROGRESSION_MAX_MINUTES = 5;

    public const MIN_ACTIVE_SECONDS = 60;

    public const FIRST_SESSION_BONUS = 20;

    /**
     * @return list<array{type: PointType, points: int, reason: string}>
     */
    public function breakdown(WorkoutSession $session): array
    {
        if ($session->active_seconds < self::MIN_ACTIVE_SECONDS) {
            return [];
        }

        $minutes = $session->activeMinutes();
        $endedAt = $session->ended_at ?? now();

        $items = [[
            'type' => PointType::Earn,
            'points' => $minutes * self::POINTS_PER_MINUTE,
            'reason' => "{$minutes} aktive Minuten",
        ]];

        $previous = WorkoutSession::query()
            ->where('user_id', $session->user_id)
            ->finished()
            ->whereKeyNot($session->getKey())
            ->where('ended_at', '<=', $endedAt)
            ->orderByDesc('ended_at')
            ->first(['id', 'active_seconds', 'ended_at']);

        if (! $previous) {
            $items[] = [
                'type' => PointType::Bonus,
                'points' => self::FIRST_SESSION_BONUS,
                'reason' => 'Erste Session – willkommen!',
            ];

            return $items;
        }

        $gain = $minutes - $previous->activeMinutes();
        if ($gain > 0) {
            $counted = min($gain, self::PROGRESSION_MAX_MINUTES);
            $items[] = [
                'type' => PointType::Bonus,
                'points' => $counted * self::PROGRESSION_POINTS_PER_MINUTE,
                'reason' => "Steigerungsbonus (+{$gain} Min.)",
            ];
        }

        $rhythm = $this->weeklyRhythmBonus($session, $endedAt);
        if ($rhythm) {
            $items[] = $rhythm;
        }

        return $items;
    }

    public function total(WorkoutSession $session): int
    {
        return array_sum(array_column($this->breakdown($session), 'points'));
    }

    /**
     * Books the points for a session (idempotent). Call inside a DB transaction.
     */
    public function award(WorkoutSession $session): int
    {
        if ($session->pointTransactions()->exists()) {
            return $session->points_awarded;
        }

        $occurredAt = $session->ended_at ?? now();
        $total = 0;

        foreach ($this->breakdown($session) as $item) {
            $transaction = new PointTransaction([
                'workout_session_id' => $session->id,
                'type' => $item['type'],
                'points' => $item['points'],
                'reason' => $item['reason'],
                'occurred_at' => $occurredAt,
            ]);
            $transaction->user()->associate($session->user_id);
            $transaction->save();
            $total += $item['points'];
        }

        $session->forceFill(['points_awarded' => $total])->save();

        return $total;
    }

    /**
     * @return array{type: PointType, points: int, reason: string}|null
     */
    private function weeklyRhythmBonus(WorkoutSession $session, \DateTimeInterface $endedAt): ?array
    {
        $end = Carbon::instance($endedAt);
        $weekStart = $end->copy()->startOfWeek();
        $dayStart = $end->copy()->startOfDay();

        $earlierThisWeek = WorkoutSession::query()
            ->where('user_id', $session->user_id)
            ->finished()
            ->whereKeyNot($session->getKey())
            ->whereBetween('ended_at', [$weekStart, $end])
            ->pluck('ended_at');

        // Only the first session of a day counts towards the rhythm.
        $alreadyTrainedToday = $earlierThisWeek->contains(
            fn ($date) => Carbon::parse($date)->greaterThanOrEqualTo($dayStart)
        );
        if ($alreadyTrainedToday) {
            return null;
        }

        $day = $earlierThisWeek
            ->map(fn ($date) => Carbon::parse($date)->toDateString())
            ->unique()
            ->count() + 1;

        if ($day < 2) {
            return null;
        }

        return [
            'type' => PointType::Bonus,
            'points' => $day === 2 ? 20 : 40,
            'reason' => "Wochenrhythmus ({$day}. Tag)",
        ];
    }
}
