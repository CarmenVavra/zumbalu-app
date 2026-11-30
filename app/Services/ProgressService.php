<?php

namespace App\Services;

use App\Enums\PointType;
use App\Models\Reward;
use App\Models\User;
use App\Models\WorkoutSession;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Read-only aggregates for the "Heute" strip and the "Fortschritt" page.
 */
class ProgressService
{
    /**
     * Active minutes per day for the last 7 days (today last).
     *
     * @return list<array{date: CarbonInterface, label: string, minutes: int, isToday: bool}>
     */
    public function lastSevenDays(User $user, ?CarbonInterface $now = null): array
    {
        $now ??= now();
        $from = $now->copy()->subDays(6)->startOfDay();

        $perDay = $user->workoutSessions()
            ->finished()
            ->where('ended_at', '>=', $from)
            ->get(['active_seconds', 'ended_at'])
            ->groupBy(fn (WorkoutSession $s) => $s->ended_at?->toDateString())
            ->map(fn (Collection $group) => WorkoutSession::secondsToMinutes((int) $group->sum('active_seconds')));

        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $from->copy()->addDays($i);
            $days[] = [
                'date' => $date,
                'label' => mb_substr($date->locale('de')->isoFormat('dd'), 0, 1),
                'minutes' => (int) ($perDay[$date->toDateString()] ?? 0),
                'isToday' => $date->isSameDay($now),
            ];
        }

        return $days;
    }

    /**
     * @return array{minutes: int, sessions: int}
     */
    public function weekStats(User $user, CarbonInterface $weekStart): array
    {
        $sessions = $user->workoutSessions()
            ->finished()
            ->whereBetween('ended_at', [$weekStart, $weekStart->copy()->endOfWeek()])
            ->get(['active_seconds']);

        return [
            'minutes' => WorkoutSession::secondsToMinutes((int) $sessions->sum('active_seconds')),
            'sessions' => $sessions->count(),
        ];
    }

    public function lastSession(User $user): ?WorkoutSession
    {
        return $user->workoutSessions()->finished()->orderByDesc('ended_at')->first();
    }

    public function bestSession(User $user): ?WorkoutSession
    {
        return $user->workoutSessions()
            ->finished()
            ->orderByDesc('active_seconds')
            ->orderByDesc('ended_at')
            ->first();
    }

    /**
     * Last N finished sessions in chronological order (for the bar chart).
     *
     * @return Collection<int, WorkoutSession>
     */
    public function chartSessions(User $user, int $limit = 12): Collection
    {
        return $user->workoutSessions()
            ->finished()
            ->orderByDesc('ended_at')
            ->limit($limit)
            ->get(['id', 'active_seconds', 'ended_at'])
            ->reverse()
            ->values();
    }

    /**
     * Session log with minute deltas vs. the previous session.
     *
     * @return Collection<int, array{session: WorkoutSession, minutes: int, delta: int|null, isBest: bool}>
     */
    public function history(User $user, int $limit = 30): Collection
    {
        $sessions = $user->workoutSessions()
            ->finished()
            ->with('dvdVideo')
            ->orderByDesc('ended_at')
            ->limit($limit + 1)
            ->get();

        $bestId = $this->bestSession($user)?->id;

        return $sessions->take($limit)->values()->map(function (WorkoutSession $session, int $i) use ($sessions, $bestId) {
            $previous = $sessions->get($i + 1);
            $minutes = $session->activeMinutes();

            return [
                'session' => $session,
                'minutes' => $minutes,
                'delta' => $previous ? $minutes - $previous->activeMinutes() : null,
                'isBest' => $session->id === $bestId,
            ];
        });
    }

    /**
     * @return array{count: int, since: CarbonInterface|null, firstMinutes: int|null, weeks: int}
     */
    public function overall(User $user): array
    {
        $first = $user->workoutSessions()->finished()->orderBy('ended_at')->first(['id', 'active_seconds', 'ended_at']);
        $count = $user->workoutSessions()->finished()->count();

        return [
            'count' => $count,
            'since' => $first?->ended_at,
            'firstMinutes' => $first?->activeMinutes(),
            'weeks' => $first?->ended_at ? max(1, (int) ceil($first->ended_at->diffInDays(now()) / 7)) : 0,
        ];
    }

    /**
     * @return array{balance: int, earned: int, redeemed: int}
     */
    public function points(User $user): array
    {
        $earned = (int) $user->pointTransactions()->where('points', '>', 0)->sum('points');
        $redeemed = (int) -$user->pointTransactions()->where('type', PointType::Redeem->value)->sum('points');

        return [
            'balance' => $user->pointBalance(),
            'earned' => $earned,
            'redeemed' => $redeemed,
        ];
    }

    /**
     * Cheapest reward that is affordable right now, and the next goal above the balance.
     *
     * @return array{affordable: Reward|null, nextGoal: Reward|null}
     */
    public function rewardGoals(User $user, int $balance): array
    {
        $rewards = $user->rewards()->orderBy('points_cost')->get();

        return [
            'affordable' => $rewards->first(fn (Reward $r) => $r->points_cost <= $balance),
            'nextGoal' => $rewards->first(fn (Reward $r) => $r->points_cost > $balance),
        ];
    }
}
