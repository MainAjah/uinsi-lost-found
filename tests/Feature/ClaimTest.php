<?php

namespace Tests\Feature;

use App\Enums\ClaimStatus;
use App\Enums\ReportStatus;
use App\Models\Claim;
use App\Models\ItemReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClaimTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_claim_routes(): void
    {
        $report = ItemReport::factory()->found()->published()->create();
        $claim = Claim::factory()->create();

        $this->get(route('reports.claims.create', $report))->assertRedirect(route('login'));
        $this->post(route('reports.claims.store', $report), [])->assertRedirect(route('login'));
        $this->get(route('claims.index'))->assertRedirect(route('login'));
        $this->get(route('claims.show', $claim))->assertRedirect(route('login'));
        $this->get(route('claims.evidence', $claim))->assertRedirect(route('login'));
    }

    public function test_claim_button_visibility_on_public_detail_page(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $foundPublished = ItemReport::factory()->for($owner)->found()->published()->create();
        $lostPublished = ItemReport::factory()->for($owner)->lost()->published()->create();
        $foundReturned = ItemReport::factory()->for($owner)->found()->returned()->create();

        // Pemilik tidak melihat tombol klaim
        $this->actingAs($owner)
            ->get(route('public.reports.show', $foundPublished))
            ->assertOk()
            ->assertDontSee('Ajukan Klaim Kepemilikan');

        // Pengguna lain melihat tombol klaim pada found+published, bukan pada lost atau returned
        $this->actingAs($otherUser)
            ->get(route('public.reports.show', $foundPublished))
            ->assertOk()
            ->assertSee('Ajukan Klaim Kepemilikan');

        $this->actingAs($otherUser)
            ->get(route('public.reports.show', $lostPublished))
            ->assertOk()
            ->assertDontSee('Ajukan Klaim Kepemilikan');

        $this->actingAs($otherUser)
            ->get(route('public.reports.show', $foundReturned))
            ->assertOk()
            ->assertDontSee('Ajukan Klaim Kepemilikan');
    }

    public function test_user_can_submit_claim_with_private_evidence_on_local_disk(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $finder = User::factory()->create();
        $claimant = User::factory()->create();
        $report = ItemReport::factory()->for($finder)->found()->published()->create();

        $pdf = UploadedFile::fake()->createWithContent('nota_pembelian.pdf', "%PDF-1.4\n%fake-pdf");

        $this->actingAs($claimant)
            ->post(route('reports.claims.store', $report), [
                'claim_reason' => 'Dompet tersebut tertinggal saat saya keluar dari ruang kelas.',
                'ownership_evidence' => 'Di dalamnya ada kartu perpustakaan atas nama saya dan stiker biru.',
                'evidence_file' => $pdf,
                'status' => ClaimStatus::Approved->value, // percobaan manipulasi status
            ])
            ->assertRedirect();

        $claim = Claim::where('item_report_id', $report->id)
            ->where('claimant_id', $claimant->id)
            ->firstOrFail();

        $this->assertSame(ClaimStatus::Submitted, $claim->status);
        $this->assertNotNull($claim->evidence_file_path);
        $this->assertStringStartsWith('claim-evidence/', $claim->evidence_file_path);

        Storage::disk('local')->assertExists($claim->evidence_file_path);
        Storage::disk('public')->assertMissing($claim->evidence_file_path);

        // Bukti klaim tidak boleh muncul di halaman detail publik
        $this->get(route('public.reports.show', $report))
            ->assertOk()
            ->assertDontSee('kartu perpustakaan atas nama saya')
            ->assertDontSee($claim->evidence_file_path);
    }

    public function test_owner_cannot_claim_their_own_report(): void
    {
        $owner = User::factory()->create();
        $report = ItemReport::factory()->for($owner)->found()->published()->create();

        $this->actingAs($owner)
            ->get(route('reports.claims.create', $report))
            ->assertForbidden();

        $this->actingAs($owner)
            ->post(route('reports.claims.store', $report), [
                'claim_reason' => 'Mengklaim laporan sendiri.',
                'ownership_evidence' => 'Bukti sendiri.',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('claims', 0);
    }

    public function test_cannot_claim_ineligible_reports_or_submit_duplicate_claim(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $lostReport = ItemReport::factory()->lost()->published()->create();
        $pendingReport = ItemReport::factory()->found()->create(['status' => ReportStatus::PendingReview]);
        $returnedReport = ItemReport::factory()->found()->returned()->create();
        $foundPublished = ItemReport::factory()->found()->published()->create();

        // Lost report ditolak
        $this->actingAs($user)
            ->post(route('reports.claims.store', $lostReport), [
                'claim_reason' => 'Alasan',
                'ownership_evidence' => 'Bukti',
            ])
            ->assertSessionHasErrors('claim');

        // Non-publik 404
        $this->actingAs($user)
            ->post(route('reports.claims.store', $pendingReport), [
                'claim_reason' => 'Alasan',
                'ownership_evidence' => 'Bukti',
            ])
            ->assertNotFound();

        // Returned ditolak
        $this->actingAs($user)
            ->post(route('reports.claims.store', $returnedReport), [
                'claim_reason' => 'Alasan',
                'ownership_evidence' => 'Bukti',
            ])
            ->assertSessionHasErrors('claim');

        // Klaim pertama berhasil
        $this->actingAs($user)
            ->post(route('reports.claims.store', $foundPublished), [
                'claim_reason' => 'Alasan pertama',
                'ownership_evidence' => 'Bukti pertama',
            ])
            ->assertRedirect();

        // Klaim kedua oleh user yang sama ditolak (D-11)
        $this->actingAs($user)
            ->post(route('reports.claims.store', $foundPublished), [
                'claim_reason' => 'Alasan kedua',
                'ownership_evidence' => 'Bukti kedua',
            ])
            ->assertSessionHasErrors('claim');

        // User berbeda tetap bisa mengajukan klaim pada laporan yang sama (D-11)
        $this->actingAs($otherUser)
            ->post(route('reports.claims.store', $foundPublished), [
                'claim_reason' => 'Alasan user lain',
                'ownership_evidence' => 'Bukti user lain',
            ])
            ->assertRedirect();

        $this->assertDatabaseCount('claims', 2);
    }

    public function test_claim_and_evidence_are_only_visible_to_claimant_and_admin(): void
    {
        Storage::fake('local');

        $claimant = User::factory()->create();
        $stranger = User::factory()->create();
        $admin = User::factory()->admin()->create();

        Storage::disk('local')->put('claim-evidence/test.pdf', '%PDF-1.4 test');

        $claim = Claim::factory()->for($claimant, 'claimant')->create([
            'ownership_evidence' => 'Bukti rahasia milik pemohon',
            'evidence_file_path' => 'claim-evidence/test.pdf',
        ]);

        // Pemohon dapat melihat daftar & detail klaim serta mengunduh bukti
        $this->actingAs($claimant)->get(route('claims.index'))->assertOk()->assertSee($claim->itemReport->title);
        $this->actingAs($claimant)->get(route('claims.show', $claim))->assertOk()->assertSee('Bukti rahasia milik pemohon');
        $this->actingAs($claimant)
            ->get(route('claims.evidence', $claim))
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        // Admin dapat melihat detail & bukti
        $this->actingAs($admin)->get(route('claims.show', $claim))->assertOk()->assertSee('Bukti rahasia milik pemohon');
        $this->actingAs($admin)->get(route('claims.evidence', $claim))->assertOk();

        // Pengguna lain dilarang (403) dan tidak melihat di daftar klaimnya
        $this->actingAs($stranger)->get(route('claims.index'))->assertOk()->assertDontSee($claim->itemReport->title);
        $this->actingAs($stranger)->get(route('claims.show', $claim))->assertForbidden();
        $this->actingAs($stranger)->get(route('claims.evidence', $claim))->assertForbidden();
    }

    public function test_claimant_can_edit_evidence_only_when_needs_more_info(): void
    {
        $claimant = User::factory()->create();

        $submittedClaim = Claim::factory()->for($claimant, 'claimant')->create([
            'status' => ClaimStatus::Submitted,
        ]);

        $this->actingAs($claimant)->get(route('claims.edit', $submittedClaim))->assertForbidden();
        $this->actingAs($claimant)->put(route('claims.update', $submittedClaim), [
            'claim_reason' => 'Ubah',
            'ownership_evidence' => 'Ubah',
        ])->assertForbidden();

        $needsInfoClaim = Claim::factory()->for($claimant, 'claimant')->create([
            'status' => ClaimStatus::NeedsMoreInfo,
            'admin_note' => 'Mohon lampirkan nomor seri.',
        ]);

        $this->actingAs($claimant)->get(route('claims.edit', $needsInfoClaim))->assertOk();
        $this->actingAs($claimant)->put(route('claims.update', $needsInfoClaim), [
            'claim_reason' => 'Alasan diperbarui',
            'ownership_evidence' => 'Nomor seri SN-991122',
        ])->assertRedirect(route('claims.show', $needsInfoClaim));

        $needsInfoClaim->refresh();
        $this->assertSame('Nomor seri SN-991122', $needsInfoClaim->ownership_evidence);
        $this->assertSame(ClaimStatus::UnderReview, $needsInfoClaim->status);
    }
}
