<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Membuat akun admin untuk development/demo.
     *
     * Password TIDAK ditulis di kode. Sumbernya:
     * 1. DEMO_ADMIN_PASSWORD pada .env (disarankan)
     * 2. Jika kosong, dibuat acak dan ditampilkan sekali di terminal
     *
     * Jangan pernah memakai password pribadi atau password produksi di sini.
     */
    public function run(): void
    {
        $name = env('DEMO_ADMIN_NAME', 'Admin Demo Kelompok 2');
        $email = env('DEMO_ADMIN_EMAIL', 'admin.demo@example.test');
        $password = env('DEMO_ADMIN_PASSWORD');
        $generated = false;

        if (blank($password)) {
            $password = Str::password(16);
            $generated = true;
        }

        $admin = User::firstOrNew(['email' => $email]);

        // role tidak termasuk Fillable, jadi wajib forceFill
        $admin->forceFill([
            'name' => $name,
            'password' => $password,
            'role' => UserRole::Admin,
            'email_verified_at' => now(),
        ])->save();

        $this->command?->info("Akun admin demo siap: {$email}");

        if ($generated) {
            $this->command?->warn("DEMO_ADMIN_PASSWORD kosong. Password acak: {$password}");
            $this->command?->warn('Password ini hanya ditampilkan sekali. Set DEMO_ADMIN_PASSWORD di .env agar konsisten.');
        }
    }
}
