<?php

namespace Database\Factories;

use App\Enums\Difficulty;
use App\Models\DvdVideo;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DvdVideo>
 */
class DvdVideoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->randomElement(['Salsa', 'Merengue', 'Cumbia', 'Reggaeton', 'Samba', 'Bachata']).' '.fake()->word(),
            'dvd_label' => 'DVD '.fake()->numberBetween(1, 3).' – Track '.fake()->numberBetween(1, 9),
            'description' => fake()->sentence(),
            'difficulty' => fake()->randomElement(Difficulty::cases()),
            'estimated_minutes' => fake()->numberBetween(5, 25),
            'notes' => null,
            'sort_order' => 0,
            'is_active' => true,
        ];
    }

    public function difficulty(Difficulty $difficulty): static
    {
        return $this->state(['difficulty' => $difficulty]);
    }
}
