<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

/**
 * Zumbalu has no public sign-up. Accounts are created on the server:
 *   php artisan zumbalu:create-user "Lena" lena@example.de
 */
class CreateUserCommand extends Command
{
    protected $signature = 'zumbalu:create-user {name} {email} {--password= : Passwort (sonst interaktive Abfrage)}';

    protected $description = 'Legt ein Zumbalu-Konto an';

    public function handle(): int
    {
        $password = $this->option('password') ?: $this->secret('Passwort (mind. 8 Zeichen)');

        $data = [
            'name' => $this->argument('name'),
            'email' => $this->argument('email'),
            'password' => $password,
        ];

        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::min(8)],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::create($validator->validated());
        $this->info("Konto für {$data['email']} angelegt.");

        return self::SUCCESS;
    }
}
