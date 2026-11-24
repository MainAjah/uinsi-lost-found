<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed database pengembangan.
     *
     * Hanya akun demo dan data referensi berlabel. Tidak ada laporan
     * contoh di sini — data laporan demo dibuat terpisah pada Tahap 12
     * agar tidak tercampur dengan data pengujian.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            DemoUserSeeder::class,
            CategorySeeder::class,
            LocationSeeder::class,
        ]);
    }
}
