<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SuperAdminSeeder extends Seeder
{
    /**
     * Creates the first Super Administrator from environment variables, so no
     * default credentials are ever committed to the repository.
     *
     *   ADMIN_EMAIL=you@example.com ADMIN_PASSWORD=... php artisan db:seed
     *
     * If ADMIN_PASSWORD is not set, a random one is generated and printed once.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');

        if (! $email) {
            $this->command?->warn('ADMIN_EMAIL not set; skipping Super Administrator creation.');

            return;
        }

        if (User::where('email', $email)->exists()) {
            return;
        }

        $password = env('ADMIN_PASSWORD') ?: Str::password(16);

        $user = User::create([
            'name' => env('ADMIN_NAME', 'Super Administrator'),
            'email' => $email,
            'password' => $password,
            'is_active' => true,
        ]);
        $user->assignRole('Super Administrator');

        if (! env('ADMIN_PASSWORD')) {
            $this->command?->info("Super Administrator created: {$email} / {$password} (shown once, change it after login)");
        }
    }
}
