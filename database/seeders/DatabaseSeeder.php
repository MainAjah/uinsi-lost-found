<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed database pengembangan dan demo.
     *
     * Akun demo, data referensi, dan laporan fiktif berlabel `[DEMO]`.
     * `DemoReportSeeder` otomatis dilewati bila APP_ENV=production.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            DemoUserSeeder::class,
            CategorySeeder::class,
            LocationSeeder::class,
            DemoReportSeeder::class,
        ]);
    }
}
