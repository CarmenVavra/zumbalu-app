<?php

namespace App\Http\Requests;

use App\Enums\Difficulty;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DvdVideoIndexRequest extends FormRequest
{
    public const SORTS = [
        'recent' => 'Zuletzt genutzt',
        'most' => 'Am häufigsten getanzt',
        'title' => 'Titel (A–Z)',
    ];

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'difficulty' => ['nullable', Rule::enum(Difficulty::class)],
            'sort' => ['nullable', Rule::in(array_keys(self::SORTS))],
        ];
    }

    public function search(): ?string
    {
        return $this->validated('q');
    }

    public function difficulty(): ?Difficulty
    {
        return Difficulty::tryFrom((string) $this->validated('difficulty'));
    }

    public function sort(): string
    {
        return $this->validated('sort') ?? 'recent';
    }
}
