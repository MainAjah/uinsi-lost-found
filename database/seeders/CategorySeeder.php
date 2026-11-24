<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

/**
 * Kategori awal sesuai keputusan D-12.
 * Seeder ini idempoten: nama yang sudah ada tidak diduplikasi.
 */
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Elektronik', 'description' => 'Ponsel, laptop, charger, earphone, dan perangkat elektronik lain.'],
            ['name' => 'Dompet & Tas', 'description' => 'Dompet, tas, ransel, dan wadah penyimpanan barang.'],
            ['name' => 'Kunci', 'description' => 'Kunci kendaraan, kunci kamar, dan gantungan kunci.'],
            ['name' => 'Dokumen & Kartu', 'description' => 'KTM, KTP, SIM, buku, dan dokumen penting lain.'],
            ['name' => 'Pakaian & Aksesori', 'description' => 'Jaket, sepatu, topi, jam tangan, dan aksesori.'],
            ['name' => 'Buku & Alat Tulis', 'description' => 'Buku catatan, modul, alat tulis, dan perlengkapan kuliah.'],
            ['name' => 'Lainnya', 'description' => 'Barang yang tidak termasuk kategori di atas.'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description'], 'is_active' => true],
            );
        }
    }
}
