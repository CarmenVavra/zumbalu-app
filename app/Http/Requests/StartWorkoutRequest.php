<?php

namespace App\Http\Requests;

use App\Enums\Mood;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StartWorkoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'dvd_video_id' => $this->filled('dvd_video_id') ? $this->input('dvd_video_id') : null,
            'target_minutes' => $this->filled('target_minutes') ? $this->input('target_minutes') : null,
            'mood_before' => $this->filled('mood_before') ? $this->input('mood_before') : null,
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'dvd_video_id' => [
                'nullable',
                'integer',
                Rule::exists('dvd_videos', 'id')
                    ->where('user_id', $this->user()?->id)
                    ->whereNull('deleted_at'),
            ],
            'target_minutes' => ['nullable', 'integer', 'min:1', 'max:180'],
            'mood_before' => ['nullable', Rule::enum(Mood::class)],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'dvd_video_id' => 'Video',
            'target_minutes' => 'Zielzeit',
            'mood_before' => 'Stimmung',
        ];
    }
}
