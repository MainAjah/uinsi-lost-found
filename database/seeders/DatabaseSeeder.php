<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed database pengembangan.
     *
     * Hanya akun demo berlabel. Tidak ada data palsu yang
     * disamarkan sebagai data nyata.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
        ]);
    }
}
