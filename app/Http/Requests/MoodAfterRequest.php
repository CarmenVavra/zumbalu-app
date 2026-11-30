<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MoodAfterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'mood_after' => ['required', 'integer', 'between:1,5'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['mood_after' => 'Stimmung danach'];
    }
}
