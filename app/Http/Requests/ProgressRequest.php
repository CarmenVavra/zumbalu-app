<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProgressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'tab' => ['nullable', Rule::in(['verlauf', 'belohnungen'])],
            'einloesen' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function tab(): string
    {
        return $this->validated('tab') ?? ($this->validated('einloesen') ? 'belohnungen' : 'verlauf');
    }

    public function redeemId(): ?int
    {
        $id = $this->validated('einloesen');

        return $id === null ? null : (int) $id;
    }
}
