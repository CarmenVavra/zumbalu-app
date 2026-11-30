<?php

namespace App\Http\Requests;

use App\Enums\Mood;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TodayRequest extends FormRequest
{
    public const SESSION_KEY = 'zumbalu.mood';

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'mood' => ['nullable', Rule::enum(Mood::class)],
            'vorschlag' => ['nullable', 'integer', 'min:0', 'max:1000'],
        ];
    }

    /**
     * Mood for today: explicit choice > remembered choice of today > balanced.
     */
    public function mood(): Mood
    {
        $today = now()->toDateString();
        $chosen = Mood::tryFrom((string) $this->validated('mood'));

        if ($chosen) {
            $this->session()->put(self::SESSION_KEY, ['date' => $today, 'mood' => $chosen->value]);

            return $chosen;
        }

        $stored = $this->session()->get(self::SESSION_KEY);
        if (is_array($stored) && ($stored['date'] ?? null) === $today) {
            return Mood::tryFrom((string) ($stored['mood'] ?? '')) ?? Mood::Balanced;
        }

        return Mood::Balanced;
    }

    public function offset(): int
    {
        return (int) ($this->validated('vorschlag') ?? 0);
    }
}
