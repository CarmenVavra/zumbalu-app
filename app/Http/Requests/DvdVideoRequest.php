<?php

namespace App\Http\Requests;

use App\Enums\Difficulty;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DvdVideoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Ownership is enforced via route "can:" middleware.
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'estimated_minutes' => $this->filled('estimated_minutes') ? $this->input('estimated_minutes') : null,
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'dvd_label' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:500'],
            'difficulty' => ['required', Rule::enum(Difficulty::class)],
            'estimated_minutes' => ['nullable', 'integer', 'min:1', 'max:180'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'title' => 'Titel',
            'dvd_label' => 'DVD-Zuordnung',
            'description' => 'Kurze Beschreibung',
            'difficulty' => 'Schwierigkeitsgrad',
            'estimated_minutes' => 'Richtdauer',
            'notes' => 'Persönliche Notiz',
        ];
    }
}
