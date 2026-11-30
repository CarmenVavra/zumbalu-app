<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_page_requires_login(): void
    {
        $this->get(route('account.edit'))->assertRedirect(route('login'));
    }

    public function test_account_page_shows_password_form(): void
    {
        $user = User::factory()->create(['name' => 'Admin', 'email' => 'admin@example.at']);

        $this->actingAs($user)->get(route('account.edit'))
            ->assertOk()
            ->assertSee('admin@example.at')
            ->assertSee('Passwort ändern')
            ->assertSee('Aktuelles Passwort');
    }

    public function test_navigation_links_to_account_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('today'))
            ->assertSee(route('account.edit'));
    }

    public function test_user_can_change_password(): void
    {
        $user = User::factory()->create(['password' => 'password', 'remember_token' => 'alt-token']);

        $this->actingAs($user)
            ->put(route('account.password'), [
                'current_password' => 'password',
                'password' => 'neues-passwort-1',
                'password_confirmation' => 'neues-passwort-1',
            ])
            ->assertRedirect(route('account.edit'))
            ->assertSessionHas('status');

        $user->refresh();
        $this->assertTrue(Hash::check('neues-passwort-1', $user->password));
        $this->assertNotSame('alt-token', $user->remember_token);
        $this->assertAuthenticatedAs($user);

        // New password works for the next login.
        $this->post(route('logout'));
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'neues-passwort-1'])
            ->assertRedirect(route('today'));
    }

    public function test_current_password_must_be_correct(): void
    {
        $user = User::factory()->create(['password' => 'password']);

        $this->actingAs($user)
            ->put(route('account.password'), [
                'current_password' => 'falsch',
                'password' => 'neues-passwort-1',
                'password_confirmation' => 'neues-passwort-1',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_new_password_must_be_confirmed_long_enough_and_different(): void
    {
        $user = User::factory()->create(['password' => 'password']);

        $this->actingAs($user)
            ->put(route('account.password'), [
                'current_password' => 'password',
                'password' => 'kurz',
                'password_confirmation' => 'anders',
            ])
            ->assertSessionHasErrors('password');

        $this->actingAs($user)
            ->put(route('account.password'), [
                'current_password' => 'password',
                'password' => 'password',
                'password_confirmation' => 'password',
            ])
            ->assertSessionHasErrors(['password' => 'Das neue Passwort muss sich vom aktuellen unterscheiden.']);
    }
}
