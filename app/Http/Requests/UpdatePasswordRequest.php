<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdatePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'confirmed', 'max:255', 'different:current_password', Password::min(8)],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'current_password.required' => 'Bitte gib dein aktuelles Passwort ein.',
            'current_password.current_password' => 'Das aktuelle Passwort stimmt nicht.',
            'password.required' => 'Bitte wähle ein neues Passwort.',
            'password.confirmed' => 'Die beiden Passwörter stimmen noch nicht überein.',
            'password.min' => 'Dein neues Passwort braucht mindestens 8 Zeichen.',
            'password.different' => 'Das neue Passwort muss sich vom aktuellen unterscheiden.',
        ];
    }
}
