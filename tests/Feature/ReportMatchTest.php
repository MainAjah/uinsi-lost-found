<?php

namespace Tests\Feature;

use App\Enums\ReportStatus;
use App\Models\Category;
use App\Models\ItemReport;
use App\Models\Location;
use App\Models\User;
use App\Support\ReportMatchService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportMatchTest extends TestCase
{
    use RefreshDatabase;

    public function test_match_service_scores_opposite_type_published_reports_by_rules(): void
    {
        $elektronik = Category::factory()->create();
        $buku = Category::factory()->create();
        $perpus = Location::factory()->create();
        $kantin = Location::factory()->create();

        $lost = ItemReport::factory()->lost()->published()->create([
            'title' => 'Flashdisk Sandisk Hitam',
            'category_id' => $elektronik->id,
            'location_id' => $perpus->id,
            'incident_date' => '2026-11-20',
        ]);

        // Cocok kuat: found + published + kategori + lokasi + kata kunci + tanggal dekat (skor 100)
        $strongMatch = ItemReport::factory()->found()->published()->create([
            'title' => 'Ditemukan Flashdisk Sandisk',
            'category_id' => $elektronik->id,
            'location_id' => $perpus->id,
            'incident_date' => '2026-11-21',
        ]);

        // Cocok lemah: hanya lokasi sama (25)
        $weakMatch = ItemReport::factory()->found()->published()->create([
            'title' => 'Payung Lipat',
            'category_id' => $buku->id,
            'location_id' => $perpus->id,
            'incident_date' => '2026-10-01',
        ]);

        // Tidak cocok: jenis sama (lost), atau pending_review, atau tidak relevan (skor 0)
        $sameType = ItemReport::factory()->lost()->published()->create([
            'title' => 'Flashdisk Sandisk',
            'category_id' => $elektronik->id,
            'location_id' => $perpus->id,
            'incident_date' => '2026-11-20',
        ]);
        $pending = ItemReport::factory()->found()->create([
            'title' => 'Flashdisk Sandisk',
            'category_id' => $elektronik->id,
            'location_id' => $perpus->id,
            'incident_date' => '2026-11-20',
            'status' => ReportStatus::PendingReview,
        ]);
        $unrelated = ItemReport::factory()->found()->published()->create([
            'title' => 'Sepatu Olahraga',
            'category_id' => $buku->id,
            'location_id' => $kantin->id,
            'incident_date' => '2026-09-01',
        ]);

        $results = app(ReportMatchService::class)->recommendFor($lost);
        $ids = $results->pluck('report.id')->all();

        $this->assertSame([$strongMatch->id, $weakMatch->id], $ids);
        $this->assertGreaterThan($results[1]['score'], $results[0]['score']);
        $this->assertNotContains($sameType->id, $ids);
        $this->assertNotContains($pending->id, $ids);
        $this->assertNotContains($unrelated->id, $ids);
    }

    public function test_recommendations_are_shown_as_possibility_on_report_detail(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $location = Location::factory()->create();

        $lost = ItemReport::factory()->for($user)->lost()->create([
            'title' => 'Dompet Kulit Cokelat',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'incident_date' => now()->subDays(2),
            'status' => ReportStatus::PendingReview,
        ]);

        $found = ItemReport::factory()->found()->published()->create([
            'title' => 'Dompet Kulit',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'incident_date' => now()->subDay(),
        ]);

        $this->actingAs($user)
            ->get(route('reports.show', $lost))
            ->assertOk()
            ->assertSee('Kemungkinan Kecocokan')
            ->assertSee('hanya menampilkan nama dan gambar barang')
            ->assertSee($found->title);
    }
}
