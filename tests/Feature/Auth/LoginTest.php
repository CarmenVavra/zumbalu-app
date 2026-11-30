<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_shown_in_german(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Anmelden')
            ->assertSee('Angemeldet bleiben')
            ->assertSee('Passwort vergessen?');
    }

    public function test_guests_are_redirected_to_login(): void
    {
        foreach (['today', 'timer', 'dvds.index', 'progress'] as $route) {
            $this->get(route($route))->assertRedirect(route('login'));
        }
    }

    public function test_user_can_log_in(): void
    {
        $user = User::factory()->create(['password' => 'geheim-123']);

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'geheim-123'])
            ->assertRedirect(route('today'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_remember_me_sets_a_remember_token(): void
    {
        $user = User::factory()->create(['password' => 'geheim-123', 'remember_token' => null]);

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'geheim-123', 'remember' => '1']);

        $this->assertNotNull($user->fresh()->remember_token);
    }

    public function test_wrong_password_shows_a_generic_friendly_error(): void
    {
        $user = User::factory()->create(['password' => 'geheim-123']);

        $this->from(route('login'))
            ->post(route('login.store'), ['email' => $user->email, 'password' => 'falsch'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('login');

        $this->assertGuest();
        $this->get(route('login'))->assertSee('E-Mail oder Passwort stimmt nicht');
    }

    public function test_validation_requires_email_and_password(): void
    {
        $this->post(route('login.store'), ['email' => 'kein-mail', 'password' => ''])
            ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_login_is_rate_limited(): void
    {
        $user = User::factory()->create(['password' => 'geheim-123']);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), ['email' => $user->email, 'password' => 'falsch']);
        }

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'geheim-123'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_user_can_log_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
