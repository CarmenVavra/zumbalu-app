<?php

namespace App\Enums;

enum Mood: string
{
    case LowEnergy = 'low_energy';
    case Balanced = 'balanced';
    case HighEnergy = 'high_energy';

    public function label(): string
    {
        return match ($this) {
            self::LowEnergy => 'Heute wenig Energie',
            self::Balanced => 'Ganz entspannt',
            self::HighEnergy => "Heute geht's rund",
        };
    }

    /** Number of highlighted bars in the energy glyph (1–3). */
    public function bars(): int
    {
        return match ($this) {
            self::LowEnergy => 1,
            self::Balanced => 2,
            self::HighEnergy => 3,
        };
    }

    /** Position on the 1–5 mood scale used for the post-session check-in. */
    public function scale(): int
    {
        return match ($this) {
            self::LowEnergy => 2,
            self::Balanced => 3,
            self::HighEnergy => 4,
        };
    }

    /**
     * Preferred difficulties in order of fit.
     *
     * @return list<Difficulty>
     */
    public function preferredDifficulties(): array
    {
        return match ($this) {
            self::LowEnergy => [Difficulty::Easy, Difficulty::Medium],
            self::Balanced => [Difficulty::Medium, Difficulty::Easy],
            self::HighEnergy => [Difficulty::Power, Difficulty::Medium],
        };
    }
}
