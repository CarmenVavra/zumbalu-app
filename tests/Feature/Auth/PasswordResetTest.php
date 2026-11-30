<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_page_is_shown(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Link zum Zurücksetzen senden');
    }

    public function test_reset_link_is_sent_to_existing_user(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect(route('password.sent'));

        Notification::assertSentTo($user, ResetPasswordNotification::class);
        $this->get(route('password.sent'))
            ->assertOk()
            ->assertSee('Falls ein Konto existiert, haben wir dir einen Link gesendet.');
    }

    public function test_unknown_email_gets_the_same_neutral_confirmation(): void
    {
        Notification::fake();

        $this->post(route('password.email'), ['email' => 'niemand@example.de'])
            ->assertRedirect(route('password.sent'));

        Notification::assertNothingSent();
        $this->get(route('password.sent'))->assertSee('Falls ein Konto existiert');
    }

    public function test_reset_notification_is_queued_and_german(): void
    {
        $notification = new ResetPasswordNotification('token-123');
        $user = User::factory()->make(['email' => 'lena@example.de']);

        $this->assertInstanceOf(ShouldQueue::class, $notification);
        $mail = $notification->toMail($user);
        $this->assertSame('Zumbalu – Passwort zurücksetzen', $mail->subject);
        $this->assertStringContainsString('/passwort-zuruecksetzen/token-123', $mail->actionUrl);
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->assertOk()
            ->assertSee('Passwort speichern');

        $this->post(route('password.store'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'neues-passwort-1',
            'password_confirmation' => 'neues-passwort-1',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('neues-passwort-1', $user->fresh()->password));
    }

    public function test_invalid_token_shows_friendly_error(): void
    {
        $user = User::factory()->create();

        $this->post(route('password.store'), [
            'token' => 'ungueltig',
            'email' => $user->email,
            'password' => 'neues-passwort-1',
            'password_confirmation' => 'neues-passwort-1',
        ])->assertSessionHasErrors('email');
    }

    public function test_password_confirmation_must_match(): void
    {
        $user = User::factory()->create();

        $this->post(route('password.store'), [
            'token' => Password::createToken($user),
            'email' => $user->email,
            'password' => 'neues-passwort-1',
            'password_confirmation' => 'anders',
        ])->assertSessionHasErrors('password');
    }
}
