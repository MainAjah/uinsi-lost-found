<?php

namespace Tests\Feature;

use App\Enums\ReportStatus;
use App\Enums\ReportType;
use App\Models\Category;
use App\Models\ItemReport;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_only_publicly_visible_reports(): void
    {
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
        $pending = ItemReport::factory()->create(['title' => 'Rahasia Pending', 'status' => ReportStatus::PendingReview]);
        $rejected = ItemReport::factory()->rejected()->create(['title' => 'Rahasia Ditolak']);
        $closed = ItemReport::factory()->create(['title' => 'Rahasia Ditutup', 'status' => ReportStatus::Closed]);

        $this->get(route('public.reports.index'))
            ->assertOk()
            ->assertDontSee($pending->title)
            ->assertDontSee($rejected->title)
            ->assertDontSee($closed->title);

        $this->get(route('public.reports.show', $pending))->assertNotFound();
        $this->get(route('public.reports.show', $rejected))->assertNotFound();
        $this->get(route('public.reports.show', $closed))->assertNotFound();
    }

    public function test_private_fields_are_never_exposed_on_public_pages(): void
    {
        $reporter = User::factory()->create([
            'name' => 'Pelapor Rahasia',
            'email' => 'pelapor.rahasia@example.test',
        ]);

        $report = ItemReport::factory()->for($reporter)->published()->create([
            'title' => 'Jam Tangan Hitam',
            'description' => 'Ditemukan di dekat masjid kampus.',
            'private_details' => 'SERIAL-RAHASIA-9988',
            'rejection_reason' => 'CATATAN-ADMIN-INTERNAL',
        ]);

        $this->get(route('public.reports.index'))
            ->assertOk()
            ->assertSee($report->title)
            ->assertDontSee('SERIAL-RAHASIA-9988')
            ->assertDontSee('CATATAN-ADMIN-INTERNAL')
            ->assertDontSee('pelapor.rahasia@example.test')
            ->assertDontSee('Pelapor Rahasia');

        $this->get(route('public.reports.show', $report))
            ->assertOk()
            ->assertSee($report->title)
            ->assertSee($report->description)
            ->assertDontSee('SERIAL-RAHASIA-9988')
            ->assertDontSee('CATATAN-ADMIN-INTERNAL')
            ->assertDontSee('pelapor.rahasia@example.test')
            ->assertDontSee('Pelapor Rahasia');
    }

    public function test_public_search_and_filters_work_and_do_not_match_private_details(): void
    {
        $elektronik = Category::factory()->create(['name' => 'Elektronik', 'is_active' => true]);
        $kunci = Category::factory()->create(['name' => 'Kunci', 'is_active' => true]);
        $perpustakaan = Location::factory()->create(['name' => 'Perpustakaan', 'is_active' => true]);
        $rektorat = Location::factory()->create(['name' => 'Rektorat', 'is_active' => true]);

        $match = ItemReport::factory()->published()->found()->create([
            'title' => 'Powerbank Hitam',
            'category_id' => $elektronik->id,
            'location_id' => $perpustakaan->id,
            'incident_date' => '2026-11-20',
            'private_details' => 'KODE-PRIVAT-XYZ',
        ]);

        $other = ItemReport::factory()->published()->lost()->create([
            'title' => 'Kunci Motor',
            'category_id' => $kunci->id,
            'location_id' => $rektorat->id,
            'incident_date' => '2026-11-10',
        ]);

        // Filter kombinasi
        $this->get(route('public.reports.index', [
            'q' => 'Powerbank',
            'type' => ReportType::Found->value,
            'category_id' => $elektronik->id,
            'location_id' => $perpustakaan->id,
            'date_from' => '2026-11-19',
            'date_to' => '2026-11-21',
        ]))
            ->assertOk()
            ->assertSee($match->title)
            ->assertDontSee($other->title);

        // Pencarian tidak boleh mencocokkan private_details
        $this->get(route('public.reports.index', ['q' => 'KODE-PRIVAT-XYZ']))
            ->assertOk()
            ->assertDontSee($match->title)
            ->assertSee('Tidak ada laporan yang cocok');
    }

    public function test_search_treats_sql_wildcards_as_literal_text(): void
    {
        $withPercent = ItemReport::factory()->published()->create(['title' => 'Diskon 50% Sepatu']);
        $withUnderscore = ItemReport::factory()->published()->create(['title' => 'Kode A_B']);
        $plain = ItemReport::factory()->published()->create(['title' => 'Dompet Kulit']);
        $wildcardLookalike = ItemReport::factory()->published()->create(['title' => 'Kode AXB']);

        // "%" harus dicari sebagai karakter biasa, bukan "tampilkan semua".
        $this->get(route('public.reports.index', ['q' => '50%']))
            ->assertOk()
            ->assertSee($withPercent->title)
            ->assertDontSee($plain->title);

        $this->get(route('public.reports.index', ['q' => '%']))
            ->assertOk()
            ->assertSee($withPercent->title)
            ->assertDontSee($plain->title)
            ->assertDontSee($wildcardLookalike->title);

        // "_" tidak boleh cocok dengan karakter sembarang.
        $this->get(route('public.reports.index', ['q' => 'A_B']))
            ->assertOk()
            ->assertSee($withUnderscore->title)
            ->assertDontSee($wildcardLookalike->title);
    }

    public function test_public_reports_are_paginated_and_filter_parameters_are_validated(): void
    {
        ItemReport::factory()->published()->count(15)->create();

        $page1 = $this->get(route('public.reports.index'));
        $page1->assertOk();
        $this->assertCount(12, $page1->viewData('reports'));

        $page2 = $this->get(route('public.reports.index', ['page' => 2]));
        $page2->assertOk();
        $this->assertCount(3, $page2->viewData('reports'));

        $this->get(route('public.reports.index', [
            'type' => 'invalid-type',
            'date_from' => '2026-11-20',
            'date_to' => '2026-11-10',
        ]))->assertSessionHasErrors(['type', 'date_to']);
    }
}
