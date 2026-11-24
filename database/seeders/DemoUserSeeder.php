<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Akun pengguna demo (D-01/D-07). Data fiktif dan jelas diberi label demo.
 * Password diambil dari DEMO_USER_PASSWORD; tidak pernah ditulis di kode.
 */
class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('DEMO_USER_PASSWORD');
        $generated = false;

        if (blank($password)) {
            $password = Str::password(16);
            $generated = true;
        }

        $accounts = [
            [
                'name' => env('DEMO_USER_A_NAME', 'Pengguna Demo A'),
                'email' => env('DEMO_USER_A_EMAIL', 'user.a@example.test'),
            ],
            [
                'name' => env('DEMO_USER_B_NAME', 'Pengguna Demo B'),
                'email' => env('DEMO_USER_B_EMAIL', 'user.b@example.test'),
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::firstOrNew(['email' => $account['email']]);

            $user->forceFill([
                'name' => $account['name'],
                'password' => $password,
                'role' => UserRole::User,
                'email_verified_at' => now(),
            ])->save();

            $this->command?->info("Akun demo pengguna siap: {$account['email']}");
        }

        if ($generated) {
            $this->command?->warn("DEMO_USER_PASSWORD kosong. Password acak: {$password}");
            $this->command?->warn('Password ini hanya ditampilkan sekali. Set DEMO_USER_PASSWORD di .env agar konsisten.');
        }
    }
}
