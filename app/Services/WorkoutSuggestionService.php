<?php

namespace App\Services;

use App\Enums\Difficulty;
use App\Enums\Mood;
use App\Models\DvdVideo;
use App\Models\User;
use App\Models\WorkoutSession;
use App\Support\DurationSuggestion;
use App\Support\WorkoutSuggestion;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Recommends a DVD video and a gently progressing target duration.
 *
 * Rules (warm, never punishing):
 *  - First session: short, mood-dependent start (5 / 8 / 10 Min.).
 *  - Returning after a longer pause (>= 7 days): ease back in (~70 % of last time).
 *  - Low energy: lighter than last time (~75 %), never below 5 Min.
 *  - Balanced: +2 Min. if the last session went smoothly, otherwise stay.
 *  - High energy: +3 Min. if it went smoothly, otherwise +1 Min.
 *  - Never more than +3 Min. above the personal best, capped at 60 Min.
 */
class WorkoutSuggestionService
{
    public const MIN_MINUTES = 5;

    public const MAX_MINUTES = 60;

    public const MAX_STEP = 3;

    public const QUICK_START_MINUTES = 5;

    public const RETURN_AFTER_DAYS = 7;

    public function suggest(User $user, Mood $mood, int $offset = 0, ?CarbonInterface $now = null): WorkoutSuggestion
    {
        $now ??= now();
        $duration = $this->suggestDuration($user, $mood, $now);
        $candidates = $this->rankVideos($user, $mood);

        $offset = max(0, $offset);
        $video = null;
        if ($candidates->isNotEmpty()) {
            $offset %= $candidates->count();
            $video = $candidates->get($offset);
        } else {
            $offset = 0;
        }

        $reasons = [$duration->reason];
        if ($video) {
            $reasons[] = in_array($video->difficulty, $mood->preferredDifficulties(), true)
                ? 'Passt zu „'.$mood->label().'“'
                : 'Etwas Abwechslung beim Schwierigkeitsgrad';
            $reasons[] = $this->varietyReason($video, $now);
        }

        return new WorkoutSuggestion(
            mood: $mood,
            video: $video,
            duration: $duration,
            reasons: $reasons,
            candidateCount: $candidates->count(),
            offset: $offset,
        );
    }

    public function suggestDuration(User $user, Mood $mood, ?CarbonInterface $now = null): DurationSuggestion
    {
        $now ??= now();

        /** @var WorkoutSession|null $last */
        $last = $user->workoutSessions()
            ->finished()
            ->orderByDesc('ended_at')
            ->first(['id', 'active_seconds', 'target_minutes', 'ended_at']);

        if (! $last) {
            $target = match ($mood) {
                Mood::LowEnergy => self::MIN_MINUTES,
                Mood::Balanced => 8,
                Mood::HighEnergy => 10,
            };

            return new DurationSuggestion(
                targetMinutes: $target,
                lastMinutes: null,
                bestMinutes: null,
                isReturning: false,
                isFirstSession: true,
                reason: "Für den Anfang reichen {$target} Min. – ganz entspannt reinkommen.",
            );
        }

        $lastMinutes = $last->activeMinutes();
        $bestMinutes = WorkoutSession::secondsToMinutes(
            (int) $user->workoutSessions()->finished()->max('active_seconds')
        );

        if ($this->isReturning($last, $now)) {
            $target = $this->clamp((int) round($lastMinutes * 0.7), $bestMinutes);
            $target = min($target, max(self::MIN_MINUTES, $lastMinutes));

            return new DurationSuggestion(
                targetMinutes: $target,
                lastMinutes: $lastMinutes,
                bestMinutes: $bestMinutes,
                isReturning: true,
                isFirstSession: false,
                reason: "Sanfter Wiedereinstieg mit {$target} Min. – jede Minute zählt.",
            );
        }

        if ($mood === Mood::LowEnergy) {
            $target = max(self::MIN_MINUTES, min($lastMinutes, (int) round($lastMinutes * 0.75)));

            return new DurationSuggestion(
                targetMinutes: $target,
                lastMinutes: $lastMinutes,
                bestMinutes: $bestMinutes,
                isReturning: false,
                isFirstSession: false,
                reason: "Heute darf es leichter sein – {$target} Min. zählen genauso.",
            );
        }

        $smooth = $last->target_minutes === null || $lastMinutes >= $last->target_minutes - 1;
        $step = match ($mood) {
            Mood::Balanced => $smooth ? 2 : 0,
            default => $smooth ? self::MAX_STEP : 1,
        };

        $target = $this->clamp($lastMinutes + $step, $bestMinutes);
        $delta = $target - $lastMinutes;

        $reason = $delta > 0
            ? "Schrittweise Steigerung: {$lastMinutes} → {$target} Min. (+{$delta} Min.)"
            : "Wir bleiben bei {$target} Min. – Wiederholung macht stark.";

        return new DurationSuggestion(
            targetMinutes: $target,
            lastMinutes: $lastMinutes,
            bestMinutes: $bestMinutes,
            isReturning: false,
            isFirstSession: false,
            reason: $reason,
        );
    }

    /**
     * Candidate videos ordered by fit:
     *  1. difficulty matches the mood (preferred > secondary > other),
     *  2. not the video danced last time (if alternatives exist),
     *  3. longest time since last danced (never danced first).
     *
     * @return Collection<int, DvdVideo>
     */
    public function rankVideos(User $user, Mood $mood): Collection
    {
        $videos = $user->dvdVideos()->where('is_active', true)->withStats()->get();

        $lastVideoId = $user->workoutSessions()
            ->finished()
            ->orderByDesc('ended_at')
            ->value('dvd_video_id');

        $preferred = $mood->preferredDifficulties();

        return $videos->sortBy([
            fn (DvdVideo $a, DvdVideo $b) => $this->fitGroup($a, $preferred) <=> $this->fitGroup($b, $preferred),
            fn (DvdVideo $a, DvdVideo $b) => ($a->id === $lastVideoId) <=> ($b->id === $lastVideoId),
            fn (DvdVideo $a, DvdVideo $b) => $this->fitRank($a, $preferred) <=> $this->fitRank($b, $preferred),
            fn (DvdVideo $a, DvdVideo $b) => (string) $a->last_danced_at <=> (string) $b->last_danced_at,
            fn (DvdVideo $a, DvdVideo $b) => $a->id <=> $b->id,
        ])->values();
    }

    public function isReturning(WorkoutSession $last, CarbonInterface $now): bool
    {
        return $last->ended_at !== null
            && $last->ended_at->copy()->startOfDay()->diffInDays($now->copy()->startOfDay()) >= self::RETURN_AFTER_DAYS;
    }

    /** Is this user coming back after a longer break? (used for the welcome-back greeting) */
    public function userIsReturning(User $user, ?CarbonInterface $now = null): bool
    {
        $last = $user->workoutSessions()->finished()->orderByDesc('ended_at')->first(['id', 'ended_at']);

        return $last !== null && $this->isReturning($last, $now ?? now());
    }

    private function clamp(int $target, int $bestMinutes): int
    {
        $target = min($target, $bestMinutes + self::MAX_STEP, self::MAX_MINUTES);

        return max(self::MIN_MINUTES, $target);
    }

    /** @param  list<Difficulty>  $preferred */
    private function fitGroup(DvdVideo $video, array $preferred): int
    {
        return in_array($video->difficulty, $preferred, true) ? 0 : 1;
    }

    /** @param  list<Difficulty>  $preferred */
    private function fitRank(DvdVideo $video, array $preferred): int
    {
        $index = array_search($video->difficulty, $preferred, true);

        return $index === false ? count($preferred) : (int) $index;
    }

    private function varietyReason(DvdVideo $video, CarbonInterface $now): string
    {
        if (! $video->last_danced_at) {
            return 'Abwechslung: noch nie getanzt – Zeit für was Neues';
        }

        $days = (int) Carbon::parse($video->last_danced_at)->startOfDay()->diffInDays($now->copy()->startOfDay());

        return match (true) {
            $days <= 0 => 'Heute schon getanzt – du kennst die Schritte',
            $days === 1 => 'Abwechslung: seit gestern nicht getanzt',
            default => "Abwechslung: seit {$days} Tagen nicht getanzt",
        };
    }
}
