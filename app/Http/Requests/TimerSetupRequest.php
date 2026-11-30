<?php

namespace App\Http\Requests;

use App\Enums\Mood;
use Illuminate\Foundation\Http\FormRequest;

class TimerSetupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'video' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function videoId(): ?int
    {
        $id = $this->validated('video');

        return $id === null ? null : (int) $id;
    }

    /** Mood remembered from today's check-in on the "Heute" page. */
    public function rememberedMood(): Mood
    {
        $stored = $this->session()->get(TodayRequest::SESSION_KEY);
        if (is_array($stored) && ($stored['date'] ?? null) === now()->toDateString()) {
            return Mood::tryFrom((string) ($stored['mood'] ?? '')) ?? Mood::Balanced;
        }

        return Mood::Balanced;
    }
}
