<?php

namespace Tests\Feature;

use App\Enums\ReportStatus;
use App\Models\Category;
use App\Models\ItemReport;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicReportTest extends TestCase
{
    use RefreshDatabase;

    private function actingUser(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        return $user;
    }

    public function test_guest_is_redirected_to_login_from_home_and_public_report_detail(): void
    {
        $report = ItemReport::factory()->published()->create();

        $this->get(route('home'))->assertRedirect(route('login'));
        $this->get(route('public.reports.show', $report))->assertRedirect(route('login'));
    }

    public function test_admin_is_redirected_from_home_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_home_page_displays_only_publicly_visible_reports(): void
    {
        $this->actingUser();

        $published = ItemReport::factory()->published()->create(['title' => 'Dompet Publik']);
        $returned = ItemReport::factory()->returned()->create(['title' => 'Kunci Dikembalikan']);
        $pending = ItemReport::factory()->create(['title' => 'Laporan Pending', 'status' => ReportStatus::PendingReview]);
        $rejected = ItemReport::factory()->rejected()->create(['title' => 'Laporan Ditolak']);
        $closed = ItemReport::factory()->create(['title' => 'Laporan Ditutup', 'status' => ReportStatus::Closed]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee($published->title)
            ->assertSee($returned->title)
            ->assertDontSee($pending->title)
            ->assertDontSee($rejected->title)
            ->assertDontSee($closed->title);
    }

    public function test_non_public_reports_cannot_be_viewed_via_public_index_or_detail_url(): void
    {
        $this->actingUser();

        $pending = ItemReport::factory()->create(['title' => 'Rahasia Pending', 'status' => ReportStatus::PendingReview]);
        $rejected = ItemReport::factory()->rejected()->create(['title' => 'Rahasia Ditolak']);
        $closed = ItemReport::factory()->create(['title' => 'Rahasia Ditutup', 'status' => ReportStatus::Closed]);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee($pending->title)
            ->assertDontSee($rejected->title)
            ->assertDontSee($closed->title);

        $this->get(route('public.reports.show', $pending))->assertNotFound();
        $this->get(route('public.reports.show', $rejected))->assertNotFound();
        $this->get(route('public.reports.show', $closed))->assertNotFound();
    }

    public function test_item_details_are_only_visible_to_admin_on_public_pages(): void
    {
        $this->actingUser();

        $reporter = User::factory()->create([
            'name' => 'Pelapor Rahasia',
            'email' => 'pelapor.rahasia@example.test',
        ]);
        $category = Category::factory()->create(['name' => 'Kategori Rahasia']);
        $location = Location::factory()->create(['name' => 'Lokasi Rahasia']);

        $report = ItemReport::factory()->for($reporter)->published()->create([
            'title' => 'Jam Tangan Hitam',
            'brand' => 'Merek Rahasia',
            'color' => 'Warna Rahasia',
            'description' => 'Deskripsi rahasia barang temuan.',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'private_details' => 'SERIAL-RAHASIA-9988',
            'rejection_reason' => 'CATATAN-ADMIN-INTERNAL',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($report->title)
            ->assertSee($report->incident_date->translatedFormat('d M Y'))
            ->assertDontSee($report->brand)
            ->assertDontSee($report->color)
            ->assertDontSee($report->description)
            ->assertDontSee($category->name)
            ->assertDontSee('SERIAL-RAHASIA-9988')
            ->assertDontSee('CATATAN-ADMIN-INTERNAL')
            ->assertDontSee('pelapor.rahasia@example.test')
            ->assertDontSee('Pelapor Rahasia');

        $this->get(route('public.reports.show', $report))
            ->assertOk()
            ->assertSee($report->title)
            ->assertSee('Tanggal kejadian: '.$report->incident_date->translatedFormat('d M Y'))
            ->assertSee('Detail barang seperti merek, warna, kategori, lokasi, dan deskripsi hanya dapat dilihat oleh admin.')
            ->assertDontSee($report->description)
            ->assertDontSee($report->brand)
            ->assertDontSee($report->color)
            ->assertDontSee($category->name)
            ->assertDontSee($location->name)
            ->assertDontSee('SERIAL-RAHASIA-9988')
            ->assertDontSee('CATATAN-ADMIN-INTERNAL')
            ->assertDontSee('pelapor.rahasia@example.test')
            ->assertDontSee('Pelapor Rahasia');
    }

    public function test_found_item_photo_is_hidden_from_students_but_lost_photo_is_visible(): void
    {
        $this->actingUser();

        $found = ItemReport::factory()->found()->published()->create([
            'title' => 'Dompet Ditemukan',
            'photo_path' => 'reports/found-secret.jpg',
        ]);
        $lost = ItemReport::factory()->lost()->published()->create([
            'title' => 'Dompet Hilang',
            'photo_path' => 'reports/lost-visible.jpg',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('storage/reports/found-secret.jpg')
            ->assertSee('storage/reports/lost-visible.jpg');

        $this->get(route('public.reports.show', $found))
            ->assertOk()
            ->assertSee('image/hero/box.png')
            ->assertDontSee('storage/reports/found-secret.jpg');

        $this->get(route('public.reports.show', $lost))
            ->assertOk()
            ->assertSee('storage/reports/lost-visible.jpg');
    }

    public function test_found_item_detail_shows_collection_center_instruction(): void
    {
        $this->actingUser();

        $found = ItemReport::factory()->found()->published()->create();
        $lost = ItemReport::factory()->lost()->published()->create();

        $this->get(route('public.reports.show', $found))
            ->assertOk()
            ->assertSee('datangin pusat pengumpulan barang dan jelaskan detail dan kronologinya');

        $this->get(route('public.reports.show', $lost))
            ->assertOk()
            ->assertDontSee('datangin pusat pengumpulan barang dan jelaskan detail dan kronologinya');
    }

    public function test_admin_can_view_item_details_on_public_report_page(): void
    {
        $admin = User::factory()->admin()->create();

        $report = ItemReport::factory()->published()->found()->create([
            'title' => 'Laptop Abu-abu',
            'brand' => 'Merek Admin',
            'color' => 'Warna Admin',
            'description' => 'Deskripsi lengkap untuk admin.',
            'photo_path' => 'reports/admin-visible.jpg',
        ]);

        $this->actingAs($admin)
            ->get(route('public.reports.show', $report))
            ->assertOk()
            ->assertSee($report->title)
            ->assertSee($report->brand)
            ->assertSee($report->color)
            ->assertSee($report->description)
            ->assertSee('storage/reports/admin-visible.jpg');
    }

    public function test_home_page_separates_found_and_lost_reports_into_two_boards(): void
    {
        $this->actingUser();

        $latestFound = ItemReport::factory()->published()->found()->create([
            'title' => 'Helm Putih Ditemukan',
            'brand' => 'Eiger',
            'incident_date' => now()->subDay(),
        ]);
        $olderFound = ItemReport::factory()->published()->found()->create([
            'title' => 'Jaket Abu Ditemukan',
            'incident_date' => now()->subDays(5),
        ]);
        $lost = ItemReport::factory()->published()->lost()->create([
            'title' => 'Dompet Cokelat Hilang',
            'brand' => 'Tidak tahu',
            'incident_date' => now()->subDays(2),
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Barang Ditemukan')
            ->assertSee('Barang Hilang')
            ->assertSee($latestFound->title)
            ->assertDontSee($latestFound->brand)
            ->assertSee($olderFound->title)
            ->assertSee($lost->title)
            ->assertDontSee($lost->brand);

        $this->assertSame(
            [$latestFound->id, $olderFound->id],
            $response->viewData('foundReports')->pluck('id')->all(),
        );
        $this->assertSame([$lost->id], $response->viewData('lostReports')->pluck('id')->all());
    }

    public function test_home_boards_are_limited_to_sixty_reports_each(): void
    {
        $this->actingUser();

        ItemReport::factory()->published()->found()->count(65)->create();

        $response = $this->get(route('home'));

        $response->assertOk();
        $this->assertCount(60, $response->viewData('foundReports'));
    }

    public function test_public_search_and_filters_work_and_do_not_match_private_details(): void
    {
        $this->actingUser();

        $elektronik = Category::factory()->create(['name' => 'Elektronik', 'is_active' => true]);
        $kunci = Category::factory()->create(['name' => 'Kunci', 'is_active' => true]);
        $perpustakaan = Location::factory()->create(['name' => 'Perpustakaan', 'is_active' => true]);
        $rektorat = Location::factory()->create(['name' => 'Rektorat', 'is_active' => true]);

        $match = ItemReport::factory()->published()->found()->create([
            'title' => 'Powerbank Hitam',
            'brand' => 'Samsung',
            'category_id' => $elektronik->id,
            'location_id' => $perpustakaan->id,
            'incident_date' => '2026-11-20',
            'private_details' => 'KODE-PRIVAT-XYZ',
        ]);

        $other = ItemReport::factory()->published()->lost()->create([
            'title' => 'Kunci Motor',
            'brand' => 'Honda',
            'category_id' => $kunci->id,
            'location_id' => $rektorat->id,
            'incident_date' => '2026-11-10',
        ]);

        // Filter kombinasi
        $this->get(route('home', [
            'q' => 'Powerbank',
            'location_id' => $perpustakaan->id,
            'date' => '2026-11-20',
        ]))
            ->assertOk()
            ->assertSee($match->title)
            ->assertDontSee($other->title);

        // Pencarian publik hanya mencakup nama barang, bukan merek yang
        // merupakan detail khusus admin.
        $this->get(route('home', ['q' => 'Samsung']))
            ->assertOk()
            ->assertDontSee($match->title)
            ->assertDontSee($other->title)
            ->assertSee('Tidak ada laporan yang cocok');

        // Pencarian tidak boleh mencocokkan private_details, description, atau location_detail.
        $descriptionOnly = ItemReport::factory()->published()->found()->create([
            'title' => 'Sepatu Lari',
            'description' => 'Powerbank ada di dalam tas.',
            'location_detail' => 'Powerbank tertinggal di rak.',
        ]);

        $this->get(route('home', ['q' => 'KODE-PRIVAT-XYZ']))
            ->assertOk()
            ->assertDontSee($match->title)
            ->assertSee('Tidak ada laporan yang cocok');

        $this->get(route('home', ['q' => 'Powerbank']))
            ->assertOk()
            ->assertSee($match->title)
            ->assertDontSee($descriptionOnly->title);
    }

    public function test_search_treats_sql_wildcards_as_literal_text(): void
    {
        $this->actingUser();

        $withPercent = ItemReport::factory()->published()->create(['title' => 'Diskon 50% Sepatu']);
        $withUnderscore = ItemReport::factory()->published()->create(['title' => 'Kode A_B']);
        $plain = ItemReport::factory()->published()->create(['title' => 'Dompet Kulit']);
        $wildcardLookalike = ItemReport::factory()->published()->create(['title' => 'Kode AXB']);

        // "%" harus dicari sebagai karakter biasa, bukan "tampilkan semua".
        $this->get(route('home', ['q' => '50%']))
            ->assertOk()
            ->assertSee($withPercent->title)
            ->assertDontSee($plain->title);

        $this->get(route('home', ['q' => '%']))
            ->assertOk()
            ->assertSee($withPercent->title)
            ->assertDontSee($plain->title)
            ->assertDontSee($wildcardLookalike->title);

        // "_" tidak boleh cocok dengan karakter sembarang.
        $this->get(route('home', ['q' => 'A_B']))
            ->assertOk()
            ->assertSee($withUnderscore->title)
            ->assertDontSee($wildcardLookalike->title);
    }

    public function test_home_page_filter_parameters_are_validated(): void
    {
        $this->actingUser();

        $this->get(route('home', [
            'location_id' => 999999,
            'date' => 'bukan-tanggal',
        ]))->assertSessionHasErrors(['location_id', 'date']);

        // Filter jenis sudah dihapus karena papan sudah dipisah.
        $this->get(route('home', ['type' => 'invalid-type']))->assertOk();
    }

    public function test_old_report_list_url_redirects_to_home_with_filters(): void
    {
        $this->actingUser();

        $this->get('/laporan?q=Dompet')
            ->assertRedirect(route('home', ['q' => 'Dompet']).'#laporan-terbaru');
    }

    public function test_home_page_can_filter_reports_directly(): void
    {
        $this->actingUser();

        $lost = ItemReport::factory()->published()->lost()->create(['title' => 'Jaket Hitam Hilang']);
        $found = ItemReport::factory()->published()->found()->create(['title' => 'Helm Putih Ditemukan']);

        $this->get(route('home', ['q' => 'Jaket']))
            ->assertOk()
            ->assertSee($lost->title)
            ->assertDontSee($found->title);
    }
}
