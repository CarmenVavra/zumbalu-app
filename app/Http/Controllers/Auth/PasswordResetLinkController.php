<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public const RESEND_COOLDOWN_SECONDS = 60;

    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Always answers with the same neutral confirmation (no account enumeration).
     */
    public function store(ForgotPasswordRequest $request): RedirectResponse
    {
        Password::sendResetLink($request->only('email'));

        $request->session()->put('password_reset', [
            'email' => $request->string('email')->toString(),
            'sent_at' => now()->getTimestamp(),
        ]);

        return redirect()->route('password.sent');
    }

    public function sent(Request $request): View|RedirectResponse
    {
        $data = $request->session()->get('password_reset');
        if (! is_array($data)) {
            return redirect()->route('password.request');
        }

        $email = (string) ($data['email'] ?? '');
        $cooldown = max(0, self::RESEND_COOLDOWN_SECONDS - (now()->getTimestamp() - (int) ($data['sent_at'] ?? 0)));

        return view('auth.reset-link-sent', compact('email', 'cooldown'));
    }
}
