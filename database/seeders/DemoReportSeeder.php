<?php

namespace Database\Seeders;

use App\Enums\ReportStatus;
use App\Enums\ReportType;
use App\Models\AdminActivityLog;
use App\Models\Category;
use App\Models\ItemReport;
use App\Models\Location;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

/**
 * Data laporan fiktif untuk demonstrasi (Tahap 12).
 *
 * Semua judul diberi awalan `[DEMO]` dan deskripsi menyebut bahwa datanya
 * fiktif. Seeder ini idempoten: menjalankannya berulang tidak menggandakan
 * laporan atau notifikasi.
 *
 * Seeder ini dilewati di lingkungan produksi agar data demo tidak pernah
 * tercampur dengan data nyata.
 */
class DemoReportSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->warn('DemoReportSeeder dilewati karena APP_ENV=production.');

            return;
        }

        $admin = User::where('email', env('DEMO_ADMIN_EMAIL', 'admin.demo@example.test'))->first();
        $userA = User::where('email', env('DEMO_USER_A_EMAIL', 'user.a@example.test'))->first();
        $userB = User::where('email', env('DEMO_USER_B_EMAIL', 'user.b@example.test'))->first();

        if ($admin === null || $userA === null || $userB === null) {
            $this->command?->warn('Akun demo belum tersedia. Jalankan AdminUserSeeder dan DemoUserSeeder lebih dulu.');

            return;
        }

        $categories = Category::query()->pluck('id', 'name');
        $locations = Location::query()->pluck('id', 'name');

        $categoryId = fn (string $name): int => (int) ($categories[$name] ?? $categories->first());
        $locationId = fn (string $name): int => (int) ($locations[$name] ?? $locations->first());

        $publishedAt = now()->subDays(2);

        $reports = [
            [
                'owner' => $userA,
                'title' => '[DEMO] Dompet Kulit Cokelat',
                'brand' => 'Tidak tahu',
                'type' => ReportType::Lost,
                'category' => 'Dompet & Tas',
                'location' => 'Kantin',
                'location_detail' => 'Data demo: dekat meja kasir kantin.',
                'incident_date' => now()->subDays(3)->toDateString(),
                'description' => 'Data fiktif untuk demonstrasi. Dompet kulit cokelat berisi kartu mahasiswa dan uang tunai.',
                'private_details' => 'Data demo: ada stiker biru dan kartu perpustakaan atas nama fiktif.',
                'status' => ReportStatus::Published,
                'reviewed_by' => $admin->id,
                'reviewed_at' => $publishedAt,
            ],
            [
                'owner' => $userB,
                'title' => '[DEMO] Kunci Motor Honda',
                'brand' => 'Honda',
                'type' => ReportType::Found,
                'category' => 'Kunci',
                'location' => 'Area Parkir',
                'location_detail' => 'Data demo: ditemukan di dekat gerbang parkir.',
                'incident_date' => now()->subDays(1)->toDateString(),
                'description' => 'Data fiktif untuk demonstrasi. Kunci motor dengan gantungan kunci bergambar kartun.',
                'private_details' => 'Data demo: nomor kunci fiktif HONDA-DEMO-001.',
                'status' => ReportStatus::Published,
                'reviewed_by' => $admin->id,
                'reviewed_at' => $publishedAt,
            ],
            [
                'owner' => $userB,
                'title' => '[DEMO] Powerbank Hitam',
                'brand' => 'Samsung',
                'type' => ReportType::Found,
                'category' => 'Elektronik',
                'location' => 'Perpustakaan',
                'location_detail' => 'Data demo: meja baca lantai dua.',
                'incident_date' => now()->subDays(4)->toDateString(),
                'description' => 'Data fiktif untuk demonstrasi. Powerbank hitam 10.000 mAh dengan kabel USB-C.',
                'private_details' => 'Data demo: ada goresan kecil di sudut kanan.',
                'status' => ReportStatus::Published,
                'reviewed_by' => $admin->id,
                'reviewed_at' => $publishedAt,
            ],
            [
                'owner' => $userB,
                'title' => '[DEMO] Jaket Hoodie Abu-abu',
                'brand' => 'Eiger',
                'type' => ReportType::Found,
                'category' => 'Pakaian & Aksesori',
                'location' => 'Gedung Kuliah',
                'location_detail' => 'Data demo: tertinggal di ruang kelas.',
                'incident_date' => now()->subDays(12)->toDateString(),
                'description' => 'Data fiktif untuk demonstrasi. Jaket hoodie abu-abu ukuran L dengan resleting.',
                'private_details' => 'Data demo: ada nama fiktif di label dalam.',
                'status' => ReportStatus::Returned,
                'reviewed_by' => $admin->id,
                'reviewed_at' => $publishedAt,
            ],
            [
                'owner' => $userA,
                'title' => '[DEMO] KTM atas Nama Fiktif',
                'brand' => null,
                'type' => ReportType::Lost,
                'category' => 'Dokumen & Kartu',
                'location' => 'Perpustakaan',
                'location_detail' => 'Data demo: lantai satu.',
                'incident_date' => now()->subDays(1)->toDateString(),
                'description' => 'Data fiktif untuk demonstrasi. Kartu tanda mahasiswa atas nama fiktif.',
                'private_details' => 'Data demo: NIM fiktif 000000000.',
                'status' => ReportStatus::PendingReview,
                'reviewed_by' => null,
                'reviewed_at' => null,
            ],
            [
                'owner' => $userB,
                'title' => '[DEMO] Earphone Kabel Putih',
                'brand' => 'Samsung',
                'type' => ReportType::Found,
                'category' => 'Elektronik',
                'location' => 'Masjid Kampus',
                'location_detail' => 'Data demo: dekat rak sandal.',
                'incident_date' => now()->toDateString(),
                'description' => 'Data fiktif untuk demonstrasi. Earphone kabel putih dengan microphone.',
                'private_details' => null,
                'status' => ReportStatus::PendingReview,
                'reviewed_by' => null,
                'reviewed_at' => null,
            ],
            [
                'owner' => $userB,
                'title' => '[DEMO] Botol Minum Stainless',
                'brand' => 'Tidak tahu',
                'type' => ReportType::Found,
                'category' => 'Lainnya',
                'location' => 'Lapangan',
                'location_detail' => 'Data demo: pinggir lapangan.',
                'incident_date' => now()->subDays(6)->toDateString(),
                'description' => 'Data fiktif untuk demonstrasi. Botol minum stainless warna silver.',
                'private_details' => null,
                'status' => ReportStatus::Rejected,
                'rejection_reason' => 'Data demo: deskripsi barang belum cukup jelas untuk dipublikasikan.',
                'reviewed_by' => $admin->id,
                'reviewed_at' => $publishedAt,
            ],
        ];

        $saved = [];

        foreach ($reports as $data) {
            $report = ItemReport::withTrashed()->firstOrNew(['title' => $data['title']]);

            $report->user_id = $data['owner']->id;
            $report->fill([
                'type' => $data['type'],
                'brand' => $data['brand'],
                'description' => $data['description'],
                'private_details' => $data['private_details'],
                'category_id' => $categoryId($data['category']),
                'location_id' => $locationId($data['location']),
                'location_detail' => $data['location_detail'],
                'incident_date' => $data['incident_date'],
            ]);

            $report->status = $data['status'];
            $report->rejection_reason = $data['rejection_reason'] ?? null;
            $report->reviewed_by = $data['reviewed_by'];
            $report->reviewed_at = $data['reviewed_at'];
            $report->deleted_at = null;
            $report->save();

            $saved[$data['title']] = $report;
        }

        // Notifikasi contoh agar menu notifikasi tidak kosong saat demo.
        $this->notify($userA, '[DEMO] Laporan Dipublikasikan', 'Laporan "[DEMO] Dompet Kulit Cokelat" telah disetujui admin.');
        $this->notify($userB, '[DEMO] Laporan Dipublikasikan', 'Laporan "[DEMO] Kunci Motor Honda" telah disetujui admin.');
        $this->notify($userB, '[DEMO] Barang Telah Dikembalikan', 'Serah terima "[DEMO] Jaket Hoodie Abu-abu" telah dikonfirmasi admin.');

        // Jejak audit contoh untuk halaman detail admin.
        $this->log($admin, 'report.approved', $saved['[DEMO] Dompet Kulit Cokelat'], [
            'title' => '[DEMO] Dompet Kulit Cokelat',
            'type' => ReportType::Lost->value,
        ]);
        $this->log($admin, 'report.returned', $saved['[DEMO] Jaket Hoodie Abu-abu'], [
            'title' => '[DEMO] Jaket Hoodie Abu-abu',
            'type' => ReportType::Found->value,
        ]);

        $this->command?->info('Data demo siap: 7 laporan, 3 notifikasi.');
    }

    private function notify(User $user, string $title, string $body): void
    {
        $notification = Notification::firstOrNew([
            'user_id' => $user->id,
            'title' => $title,
        ]);

        // `user_id` tidak fillable, jadi diisi eksplisit.
        $notification->user_id = $user->id;
        $notification->body = $body;
        $notification->save();
    }

    /**
     * @param  array<string, mixed>  $meta
     */
    private function log(User $admin, string $action, Model $entity, array $meta): void
    {
        AdminActivityLog::firstOrCreate(
            [
                'actor_id' => $admin->id,
                'action' => $action,
                'entity_type' => $entity->getMorphClass(),
                'entity_id' => $entity->getKey(),
            ],
            ['meta' => $meta],
        );
    }
}
