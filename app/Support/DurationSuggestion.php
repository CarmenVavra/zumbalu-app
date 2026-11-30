<?php

namespace App\Support;

/**
 * Result of the "Minuten-Progression" calculation.
 */
final readonly class DurationSuggestion
{
    public function __construct(
        public int $targetMinutes,
        public ?int $lastMinutes,
        public ?int $bestMinutes,
        public bool $isReturning,
        public bool $isFirstSession,
        public string $reason,
    ) {}

    public function delta(): ?int
    {
        return $this->lastMinutes === null ? null : $this->targetMinutes - $this->lastMinutes;
    }
}
