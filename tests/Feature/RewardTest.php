<?php

namespace Tests\Feature;

use App\Enums\PointType;
use App\Exceptions\InsufficientPointsException;
use App\Models\PointTransaction;
use App\Models\Reward;
use App\Models\User;
use App\Services\RewardRedemptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RewardTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    private function givePoints(int $points): void
    {
        $t = new PointTransaction(['type' => PointType::Earn, 'points' => $points, 'reason' => 'Test', 'occurred_at' => now()]);
        $t->user()->associate($this->user);
        $t->save();
    }

    public function test_user_can_create_a_reward(): void
    {
        $this->actingAs($this->user)->get(route('rewards.create'))
            ->assertOk()
            ->assertSee('Neue Belohnung');

        $this->actingAs($this->user)
            ->post(route('rewards.store'), ['title' => 'Spezial-Kaffee', 'points_cost' => 200])
            ->assertRedirect(route('progress', ['tab' => 'belohnungen']));

        $this->assertDatabaseHas('rewards', ['user_id' => $this->user->id, 'title' => 'Spezial-Kaffee', 'points_cost' => 200]);
    }

    public function test_reward_validation(): void
    {
        $this->actingAs($this->user)
            ->post(route('rewards.store'), ['title' => '', 'points_cost' => 0])
            ->assertSessionHasErrors(['title', 'points_cost']);
    }

    public function test_user_can_update_and_delete_own_reward(): void
    {
        $reward = Reward::factory()->for($this->user)->create();

        $this->actingAs($this->user)->get(route('rewards.edit', $reward))->assertOk()->assertSee('Belohnung bearbeiten');
        $this->actingAs($this->user)
            ->put(route('rewards.update', $reward), ['title' => 'Kinoabend', 'points_cost' => 500])
            ->assertRedirect();
        $this->assertSame('Kinoabend', $reward->fresh()->title);

        $this->actingAs($this->user)->delete(route('rewards.destroy', $reward))->assertRedirect();
        $this->assertModelMissing($reward);
    }

    public function test_deleting_a_redeemed_reward_keeps_the_ledger(): void
    {
        $this->givePoints(300);
        $reward = Reward::factory()->for($this->user)->create(['points_cost' => 200]);
        app(RewardRedemptionService::class)->redeem($this->user, $reward);

        $this->actingAs($this->user)->delete(route('rewards.destroy', $reward));

        $this->assertSame(100, $this->user->pointBalance());
        $this->assertDatabaseCount('point_transactions', 2);
    }

    public function test_user_can_redeem_with_enough_points(): void
    {
        $this->givePoints(600);
        $reward = Reward::factory()->for($this->user)->create(['title' => 'Spezial-Kaffee', 'points_cost' => 200]);

        $this->actingAs($this->user)
            ->post(route('rewards.redeem', $reward))
            ->assertRedirect(route('progress', ['tab' => 'belohnungen']))
            ->assertSessionHas('status');

        $this->assertSame(400, $this->user->pointBalance());
        $this->assertDatabaseHas('point_transactions', [
            'user_id' => $this->user->id,
            'reward_id' => $reward->id,
            'type' => 'redeem',
            'points' => -200,
        ]);
    }

    public function test_redeeming_without_enough_points_is_refused(): void
    {
        $this->givePoints(150);
        $reward = Reward::factory()->for($this->user)->create(['points_cost' => 200]);

        $this->actingAs($this->user)
            ->post(route('rewards.redeem', $reward))
            ->assertSessionHas('error', fn ($message) => str_contains($message, 'noch 50 Pkt.'));

        $this->assertSame(150, $this->user->pointBalance());
    }

    public function test_service_throws_on_insufficient_points(): void
    {
        $reward = Reward::factory()->for($this->user)->create(['points_cost' => 200]);

        $this->expectException(InsufficientPointsException::class);
        app(RewardRedemptionService::class)->redeem($this->user, $reward);
    }

    public function test_users_cannot_touch_rewards_of_others(): void
    {
        $this->givePoints(1000);
        $foreign = Reward::factory()->create(['points_cost' => 100]);

        $this->actingAs($this->user)->post(route('rewards.redeem', $foreign))->assertForbidden();
        $this->actingAs($this->user)->get(route('rewards.edit', $foreign))->assertForbidden();
        $this->actingAs($this->user)->delete(route('rewards.destroy', $foreign))->assertForbidden();
        $this->assertSame(1000, $this->user->pointBalance());
    }

    public function test_progress_page_shows_balance_rewards_and_redeem_dialog(): void
    {
        $this->givePoints(600);
        $reward = Reward::factory()->for($this->user)->create(['title' => 'Spezial-Kaffee', 'points_cost' => 200]);
        Reward::factory()->for($this->user)->create(['title' => 'Workout-Top', 'points_cost' => 800]);

        $this->actingAs($this->user)
            ->get(route('progress', ['einloesen' => $reward->id]))
            ->assertOk()
            ->assertSee('Dein Guthaben')
            ->assertSee('Jetzt einlösbar')
            ->assertSee('noch 200 Pkt.')
            ->assertSee('Belohnung einlösen?');
    }
}
