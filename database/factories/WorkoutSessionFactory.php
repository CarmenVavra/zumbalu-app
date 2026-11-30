<?php

namespace Database\Factories;

use App\Enums\SessionStatus;
use App\Models\User;
use App\Models\WorkoutSession;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkoutSession>
 */
class WorkoutSessionFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        $endedAt = now()->subDays(fake()->numberBetween(1, 20))->setTime(18, 30);
        $active = fake()->numberBetween(5, 15) * 60;

        return [
            'user_id' => User::factory(),
            'dvd_video_id' => null,
            'status' => SessionStatus::Finished,
            'started_at' => $endedAt->copy()->subSeconds($active + 60),
            'ended_at' => $endedAt,
            'active_seconds' => $active,
            'paused_seconds' => 60,
            'target_minutes' => null,
        ];
    }

    /** A finished session with the given active minutes, ended N days ago. */
    public function minutes(int $minutes, int $daysAgo = 1): static
    {
        return $this->state(function () use ($minutes, $daysAgo) {
            $endedAt = now()->subDays($daysAgo)->setTime(18, 30);

            return [
                'started_at' => $endedAt->copy()->subMinutes($minutes + 1),
                'ended_at' => $endedAt,
                'active_seconds' => $minutes * 60,
            ];
        });
    }

    public function running(): static
    {
        return $this->state(fn () => [
            'status' => SessionStatus::Running,
            'started_at' => now()->subMinutes(5),
            'resumed_at' => now()->subMinutes(5),
            'ended_at' => null,
            'active_seconds' => 0,
            'paused_seconds' => 0,
        ]);
    }
}
