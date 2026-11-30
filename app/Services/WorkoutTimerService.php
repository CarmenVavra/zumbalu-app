<?php

namespace App\Services;

use App\Enums\Mood;
use App\Enums\SessionStatus;
use App\Models\DvdVideo;
use App\Models\User;
use App\Models\WorkoutSession;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

/**
 * Timestamp-based workout timer. Active and paused time are accumulated on
 * every state change, so a reload or a locked screen never loses progress.
 */
class WorkoutTimerService
{
    public function __construct(private readonly RewardCalculatorService $rewards) {}

    public function openSession(User $user): ?WorkoutSession
    {
        return $user->workoutSessions()->open()->with('dvdVideo')->latest('started_at')->first();
    }

    /**
     * Starts a new session – or returns the one that is still open.
     */
    public function start(User $user, ?DvdVideo $video, ?int $targetMinutes, ?Mood $mood, ?CarbonInterface $now = null): WorkoutSession
    {
        $now ??= now();

        return DB::transaction(function () use ($user, $video, $targetMinutes, $mood, $now) {
            $open = $this->openSession($user);
            if ($open) {
                return $open;
            }

            $session = new WorkoutSession([
                'dvd_video_id' => $video?->id,
                'video_title' => $video?->title,
                'status' => SessionStatus::Running,
                'started_at' => $now,
                'resumed_at' => $now,
                'target_minutes' => $targetMinutes,
                'mood_before' => $mood,
            ]);
            $session->user()->associate($user);
            $session->save();

            return $session;
        });
    }

    public function pause(WorkoutSession $session, ?CarbonInterface $now = null): WorkoutSession
    {
        $now ??= now();

        if ($session->status === SessionStatus::Running) {
            $session->forceFill([
                'active_seconds' => $session->currentActiveSeconds($now),
                'status' => SessionStatus::Paused,
                'paused_at' => $now,
                'resumed_at' => null,
            ])->save();
        }

        return $session;
    }

    public function resume(WorkoutSession $session, ?CarbonInterface $now = null): WorkoutSession
    {
        $now ??= now();

        if ($session->status === SessionStatus::Paused) {
            $session->forceFill([
                'paused_seconds' => $session->currentPausedSeconds($now),
                'status' => SessionStatus::Running,
                'resumed_at' => $now,
                'paused_at' => null,
            ])->save();
        }

        return $session;
    }

    /**
     * Finishes the session and books its points in one transaction.
     */
    public function finish(WorkoutSession $session, ?CarbonInterface $now = null): WorkoutSession
    {
        $now ??= now();

        if ($session->status === SessionStatus::Finished) {
            return $session;
        }

        return DB::transaction(function () use ($session, $now) {
            $session->forceFill([
                'active_seconds' => $session->currentActiveSeconds($now),
                'paused_seconds' => $session->currentPausedSeconds($now),
                'status' => SessionStatus::Finished,
                'ended_at' => $now,
                'resumed_at' => null,
                'paused_at' => null,
            ])->save();

            $this->rewards->award($session);

            return $session->refresh();
        });
    }

    /**
     * Discards an open session without booking anything.
     */
    public function discard(WorkoutSession $session): void
    {
        if ($session->status !== SessionStatus::Finished) {
            $session->delete();
        }
    }
}
