<?php

namespace Tests\Feature;

use App\Models\DvdVideo;
use App\Models\User;
use App\Models\WorkoutSession;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_today_page_for_a_brand_new_user(): void
    {
        $user = User::factory()->create(['name' => 'Lena Muster']);

        $this->actingAs($user)->get(route('today'))
            ->assertOk()
            ->assertSee('Hallo Lena')
            ->assertSee('Freies Training')
            ->assertSee('Timer starten')
            ->assertSee('5-Minuten-Einstieg');
    }

    public function test_today_page_with_suggestion_and_mood(): void
    {
        $user = User::factory()->create();
        DvdVideo::factory()->for($user)->create(['title' => 'Salsa Party', 'difficulty' => 'medium']);
        WorkoutSession::factory()->for($user)->minutes(11, 1)->create();

        $this->actingAs($user)->get(route('today', ['mood' => 'high_energy']))
            ->assertOk()
            ->assertSee('Salsa Party')
            ->assertSee('Warum dieser Vorschlag?')
            ->assertSee('aria-pressed="true"', false);

        // Mood is remembered for the rest of the day.
        $this->actingAs($user)->get(route('today'))->assertSee('Passt zu „Heute geht&#039;s rund“', false);
    }

    public function test_welcome_back_greeting_after_a_pause_never_mentions_missed_days(): void
    {
        $user = User::factory()->create(['name' => 'Lena']);
        WorkoutSession::factory()->for($user)->minutes(10, 12)->create();

        $this->actingAs($user)->get(route('today'))
            ->assertSee('Schön, dass du wieder da bist, Lena')
            ->assertDontSee('verpasst');
    }

    public function test_invalid_mood_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('today', ['mood' => 'wild']))
            ->assertSessionHasErrors('mood');
    }

    public function test_progress_page_renders_history_and_chart(): void
    {
        $user = User::factory()->create();
        WorkoutSession::factory()->for($user)->minutes(5, 6)->create();
        WorkoutSession::factory()->for($user)->minutes(9, 1)->create();

        $this->actingAs($user)->get(route('progress'))
            ->assertOk()
            ->assertSee('Aktive Minuten pro Session')
            ->assertSee('Session-Verlauf')
            ->assertSee('+4');
    }

    public function test_progress_tabs_keep_their_state_in_attributes_only(): void
    {
        // Regression: static state classes next to Alpine :class were never removed,
        // so after switching tabs both buttons stayed orange and both panels hidden.
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('progress', ['tab' => 'belohnungen']));

        $state = fn (string $attr, bool $active, string $tab) => sprintf(
            '%1$s="%2$s" :%1$s="(tab === \'%3$s\').toString()"',
            $attr,
            $active ? 'true' : 'false',
            $tab,
        );

        $response->assertOk()
            ->assertSee('id="tab-belohnungen"', false)
            ->assertSee($state('aria-selected', true, 'belohnungen'), false)
            ->assertSee($state('aria-selected', false, 'verlauf'), false)
            ->assertSee($state('data-active', true, 'belohnungen'), false)
            ->assertSee($state('data-active', false, 'verlauf'), false)
            ->assertDontSee(':class="tab ===', false);

        $this->actingAs($user)->get(route('progress'))
            ->assertSee($state('data-active', true, 'verlauf'), false);
    }

    public function test_seeded_demo_app_renders_all_main_pages(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::where('email', 'lena@beispiel.de')->firstOrFail();

        foreach (['today', 'timer', 'dvds.index', 'progress'] as $route) {
            $this->actingAs($user)->get(route($route))->assertOk();
        }
        $this->assertGreaterThan(0, $user->pointBalance());
    }

    public function test_legal_pages_are_public_and_use_legal_config(): void
    {
        config(['legal' => [
            'name' => 'Erika Muster',
            'address' => null,
            'zip_city' => '1230 Wien',
            'country' => 'Österreich',
            'email' => 'kontakt@example.at',
            'hoster' => 'netcup GmbH',
        ]]);

        $this->get(route('legal.imprint'))
            ->assertOk()
            ->assertSee('Impressum')
            ->assertSee('Erika Muster')
            ->assertSee('1230 Wien')
            ->assertSee('kontakt@example.at')
            ->assertSee('privates, nicht kommerzielles Projekt')
            ->assertDontSee('Telefon')
            ->assertDontSee('USt');

        $this->get(route('legal.privacy'))
            ->assertOk()
            ->assertSee('Datenschutzerklärung')
            ->assertSee('Erika Muster')
            ->assertSee('netcup GmbH');
    }

    public function test_optional_legal_address_is_shown_when_set(): void
    {
        config(['legal.address' => 'c/o Impressum-Service, Beispielgasse 1']);

        $this->get(route('legal.imprint'))->assertSee('c/o Impressum-Service, Beispielgasse 1');
    }

    public function test_pwa_files_exist_and_icon_folder_is_not_named_icons(): void
    {
        $manifest = json_decode((string) file_get_contents(public_path('manifest.webmanifest')), true);

        $this->assertSame('Zumbalu', $manifest['name']);
        $this->assertSame('standalone', $manifest['display']);
        $this->assertFileExists(public_path('sw.js'));
        $this->assertFileExists(public_path('offline.html'));
        $this->assertDirectoryExists(public_path('app-icons'));
        $this->assertDirectoryDoesNotExist(public_path('icons'));
        $this->assertDirectoryDoesNotExist(public_path('icon'));
    }
}
