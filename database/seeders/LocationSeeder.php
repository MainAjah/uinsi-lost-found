<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

/**
 * Daftar lokasi awal.
 *
 * PENTING: daftar ini masih usulan umum dan BELUM diverifikasi ke pihak kampus.
 * Sesuaikan nama gedung/area dengan kondisi UINSI sebelum demo, lalu catat
 * perubahannya di KEPUTUSAN_PROYEK.md (D-03).
 */
class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            'Gedung Rektorat',
            'Gedung Kuliah',
            'Perpustakaan',
            'Masjid Kampus',
            'Kantin',
            'Area Parkir',
            'Lapangan',
            'Lainnya',
        ];

        foreach ($locations as $name) {
            Location::firstOrCreate(
                ['name' => $name],
                ['is_active' => true],
            );
        }
    }
}
