<?php

namespace Database\Seeders;

use App\Enums\Difficulty;
use App\Enums\Mood;
use App\Enums\SessionStatus;
use App\Models\DvdVideo;
use App\Models\User;
use App\Models\WorkoutSession;
use App\Services\RewardCalculatorService;
use App\Services\RewardRedemptionService;
use Illuminate\Database\Seeder;

/**
 * Demo data so the app is usable right after `php artisan migrate --seed`.
 *
 * Demo login (local development only):
 *   E-Mail:   lena@beispiel.de
 *   Passwort: zumbalu-demo   (override with DEMO_PASSWORD in .env)
 */
class DatabaseSeeder extends Seeder
{
    public function run(RewardCalculatorService $calculator, RewardRedemptionService $redemptions): void
    {
        $user = User::query()->firstOrCreate(
            ['email' => 'lena@beispiel.de'],
            ['name' => 'Lena', 'password' => env('DEMO_PASSWORD', 'zumbalu-demo')],
        );

        if ($user->dvdVideos()->exists()) {
            $this->command?->info('Demo-Daten sind bereits vorhanden.');

            return;
        }

        $videos = collect([
            ['Salsa Party', 'DVD 1 – Track 3', 'Salsa- und Merengue-Schritte, die Choreo baut sich langsam auf.', Difficulty::Medium, 18, 'Choreo-Fokus ab Minute 4'],
            ['Merengue Mix', 'DVD 1 – Track 5', 'Klare Grundschritte und viel Schwung für gute Laune.', Difficulty::Medium, 15, 'Hüfte nicht vergessen'],
            ['Reggaeton Burn', 'DVD 2 – Track 2', 'Intensive Choreo, die Beine und Bauch fordert.', Difficulty::Power, 22, 'Wasser bereitstellen'],
            ['Latin Warm-up Flow', 'DVD 1 – Track 1', 'Sanftes Aufwärmen, perfekt zum Reinkommen.', Difficulty::Easy, 10, 'Arme locker, einfach reinkommen'],
            ['Cumbia Cooldown', 'DVD 2 – Track 6', 'Ruhiger Ausklang mit Dehnung zum Schluss.', Difficulty::Easy, 8, 'Gut für müde Tage'],
            ['Samba Fiesta', 'DVD 2 – Track 4', 'Schnelle Samba-Schritte mit Karneval-Feeling.', Difficulty::Power, 16, 'Platz zum Seitwärts-Tanzen freiräumen'],
            ['Bachata Sway', 'DVD 3 – Track 1', 'Weiche Hüftbewegungen, entspanntes Tempo.', Difficulty::Easy, 12, null],
        ])->map(function (array $row, int $i) use ($user) {
            [$title, $label, $description, $difficulty, $minutes, $notes] = $row;
            $video = new DvdVideo([
                'title' => $title,
                'dvd_label' => $label,
                'description' => $description,
                'difficulty' => $difficulty,
                'estimated_minutes' => $minutes,
                'notes' => $notes,
                'sort_order' => $i + 1,
            ]);
            $user->dvdVideos()->save($video);

            return $video;
        })->keyBy('title');

        // Gradual minute progression over the last four weeks: 3 → 12 Min.
        $history = [
            [27, 3, 'Latin Warm-up Flow', Mood::LowEnergy, 3],
            [25, 4, 'Cumbia Cooldown', Mood::Balanced, 3],
            [23, 5, 'Latin Warm-up Flow', Mood::Balanced, 4],
            [20, 5, 'Bachata Sway', Mood::LowEnergy, 3],
            [18, 6, 'Merengue Mix', Mood::Balanced, 4],
            [16, 6, 'Latin Warm-up Flow', Mood::Balanced, 4],
            [13, 6, 'Salsa Party', Mood::HighEnergy, 4],
            [11, 8, 'Reggaeton Burn', Mood::HighEnergy, 5],
            [9, 12, 'Salsa Party', Mood::HighEnergy, 5],
            [6, 9, 'Merengue Mix', Mood::Balanced, 4],
            [4, 10, 'Samba Fiesta', Mood::HighEnergy, 5],
            [1, 11, 'Merengue Mix', Mood::Balanced, 4],
        ];

        foreach ($history as [$daysAgo, $minutes, $title, $mood, $moodAfter]) {
            $video = $videos[$title];
            $endedAt = now()->subDays($daysAgo)->setTime(18, 40);

            $session = new WorkoutSession([
                'dvd_video_id' => $video->id,
                'video_title' => $video->title,
                'status' => SessionStatus::Finished,
                'started_at' => $endedAt->copy()->subMinutes($minutes + 2),
                'ended_at' => $endedAt,
                'active_seconds' => $minutes * 60 + 10,
                'paused_seconds' => 95,
                'target_minutes' => $minutes,
                'mood_before' => $mood,
                'mood_after' => $moodAfter,
            ]);
            $session->user()->associate($user);
            $session->save();

            $calculator->award($session);
        }

        $coffee = $user->rewards()->create([
            'title' => 'Spezial-Kaffee / Snack',
            'description' => 'Ein richtig guter Kaffee oder ein Lieblings-Snack.',
            'points_cost' => 200,
        ]);
        $user->rewards()->create([
            'title' => 'Neues Workout-Top oder ätherisches Öl',
            'description' => null,
            'points_cost' => 800,
        ]);
        $user->rewards()->create([
            'title' => 'Entspannter Abend ohne Pflichten',
            'description' => 'Serie, Decke, Tee – alles andere darf warten.',
            'points_cost' => 1500,
        ]);

        // One past redemption so the ledger shows both directions.
        $redemptions->redeem($user, $coffee)->forceFill(['occurred_at' => now()->subDays(8)->setTime(20, 0)])->save();
    }
}
