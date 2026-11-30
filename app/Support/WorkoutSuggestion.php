<?php

namespace App\Support;

use App\Enums\Mood;
use App\Models\DvdVideo;

/**
 * Combined video + duration recommendation for the "Heute" coach.
 */
final readonly class WorkoutSuggestion
{
    /**
     * @param  list<string>  $reasons
     */
    public function __construct(
        public Mood $mood,
        public ?DvdVideo $video,
        public DurationSuggestion $duration,
        public array $reasons,
        public int $candidateCount,
        public int $offset,
    ) {}

    public function hasAlternatives(): bool
    {
        return $this->candidateCount > 1;
    }

    public function nextOffset(): int
    {
        return $this->candidateCount > 0 ? ($this->offset + 1) % $this->candidateCount : 0;
    }
}
