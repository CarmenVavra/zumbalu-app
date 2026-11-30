<?php

namespace App\Enums;

enum Difficulty: string
{
    case Easy = 'easy';
    case Medium = 'medium';
    case Power = 'power';

    /** Full German label, e.g. for filters and forms. */
    public function label(): string
    {
        return match ($this) {
            self::Easy => 'Locker / Einstieg',
            self::Medium => 'Mittel',
            self::Power => 'Power / Choreo',
        };
    }

    /** Short label used on badges. */
    public function shortLabel(): string
    {
        return match ($this) {
            self::Easy => 'Locker',
            self::Medium => 'Mittel',
            self::Power => 'Power',
        };
    }

    /** Number of filled dots on the badge (never rely on color alone). */
    public function dots(): int
    {
        return match ($this) {
            self::Easy => 1,
            self::Medium => 2,
            self::Power => 3,
        };
    }

    /** Design token name for the difficulty color. */
    public function tone(): string
    {
        return match ($this) {
            self::Easy => 'green',
            self::Medium => 'yellow',
            self::Power => 'orange',
        };
    }

    public function level(): int
    {
        return $this->dots();
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
