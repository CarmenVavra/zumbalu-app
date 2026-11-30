<?php

namespace Database\Factories;

use App\Models\Reward;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reward>
 */
class RewardFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->randomElement(['Spezial-Kaffee', 'Neues Workout-Top', 'Kinoabend', 'Massage']),
            'description' => null,
            'points_cost' => fake()->randomElement([200, 500, 800]),
        ];
    }
}
