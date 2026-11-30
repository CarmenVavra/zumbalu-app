<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class ResetPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'confirmed', 'max:255', Password::min(8)],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'email.required' => 'Bitte gib deine E-Mail-Adresse ein.',
            'email.email' => 'Das sieht noch nicht wie eine E-Mail-Adresse aus.',
            'password.required' => 'Bitte wähle ein neues Passwort.',
            'password.confirmed' => 'Die beiden Passwörter stimmen noch nicht überein.',
            'password.min' => 'Dein Passwort braucht mindestens 8 Zeichen.',
        ];
    }
}
