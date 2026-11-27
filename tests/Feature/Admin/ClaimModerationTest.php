<?php

namespace Tests\Feature\Admin;

use App\Enums\ClaimStatus;
use App\Enums\ReportStatus;
use App\Models\AdminActivityLog;
use App\Models\Claim;
use App\Models\ItemReport;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClaimModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_regular_user_cannot_access_claim_moderation_endpoints(): void
    {
        $user = User::factory()->create();
        $claim = Claim::factory()->create();

        $this->get(route('admin.claims.index'))->assertRedirect(route('login'));
        $this->get(route('admin.claims.show', $claim))->assertRedirect(route('login'));
        $this->post(route('admin.claims.approve', $claim))->assertRedirect(route('login'));
        $this->post(route('admin.reports.return', $claim->itemReport))->assertRedirect(route('login'));

        $this->actingAs($user)->get(route('admin.claims.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.claims.show', $claim))->assertForbidden();
        $this->actingAs($user)->post(route('admin.claims.under-review', $claim))->assertForbidden();
        $this->actingAs($user)->post(route('admin.claims.needs-more-info', $claim), ['admin_note' => 'note'])->assertForbidden();
        $this->actingAs($user)->post(route('admin.claims.approve', $claim))->assertForbidden();
        $this->actingAs($user)->post(route('admin.claims.reject', $claim), ['admin_note' => 'note'])->assertForbidden();
        $this->actingAs($user)->post(route('admin.reports.return', $claim->itemReport))->assertForbidden();
    }

    public function test_admin_can_mark_under_review_and_request_more_info_with_mandatory_note(): void
    {
        $admin = User::factory()->admin()->create();
        $claim = Claim::factory()->create(['status' => ClaimStatus::Submitted]);

        $this->actingAs($admin)
            ->post(route('admin.claims.under-review', $claim))
            ->assertRedirect(route('admin.claims.show', $claim));

        $claim->refresh();
        $this->assertSame(ClaimStatus::UnderReview, $claim->status);
        $this->assertSame($admin->id, $claim->reviewed_by);
        $this->assertNotNull($claim->reviewed_at);

        // Wajib admin_note untuk needs_more_info
        $this->actingAs($admin)
            ->post(route('admin.claims.needs-more-info', $claim), ['admin_note' => ''])
            ->assertSessionHasErrors('admin_note');

        $this->actingAs($admin)
            ->post(route('admin.claims.needs-more-info', $claim), [
                'admin_note' => 'Mohon sebutkan isi spesifik di saku depan.',
            ])
            ->assertRedirect(route('admin.claims.show', $claim));

        $claim->refresh();
        $this->assertSame(ClaimStatus::NeedsMoreInfo, $claim->status);
        $this->assertSame('Mohon sebutkan isi spesifik di saku depan.', $claim->admin_note);
        $this->assertSame(2, Notification::where('user_id', $claim->claimant_id)->count());
    }

    public function test_admin_can_reject_claim_with_mandatory_note(): void
    {
        $admin = User::factory()->admin()->create();
        $claim = Claim::factory()->create(['status' => ClaimStatus::UnderReview]);

        $this->actingAs($admin)
            ->post(route('admin.claims.reject', $claim), ['admin_note' => ''])
            ->assertSessionHasErrors('admin_note');

        $this->actingAs($admin)
            ->post(route('admin.claims.reject', $claim), [
                'admin_note' => 'Ciri khusus tidak cocok dengan barang temuan.',
            ])
            ->assertRedirect(route('admin.claims.show', $claim));

        $claim->refresh();
        $this->assertSame(ClaimStatus::Rejected, $claim->status);
        $this->assertSame('Ciri khusus tidak cocok dengan barang temuan.', $claim->admin_note);
        $this->assertDatabaseHas('admin_activity_logs', [
            'actor_id' => $admin->id,
            'action' => 'claim.rejected',
            'entity_id' => $claim->id,
        ]);
    }

    public function test_approving_one_claim_auto_rejects_competing_claims_and_prevents_second_approval(): void
    {
        $admin = User::factory()->admin()->create();
        $report = ItemReport::factory()->found()->published()->create();

        $claim1 = Claim::factory()->for($report, 'itemReport')->create(['status' => ClaimStatus::UnderReview]);
        $claim2 = Claim::factory()->for($report, 'itemReport')->create(['status' => ClaimStatus::Submitted]);

        $this->actingAs($admin)
            ->post(route('admin.claims.approve', $claim1))
            ->assertRedirect(route('admin.claims.show', $claim1));

        $claim1->refresh();
        $claim2->refresh();

        $this->assertSame(ClaimStatus::Approved, $claim1->status);
        $this->assertSame(ClaimStatus::Rejected, $claim2->status);
        $this->assertNotNull($claim2->admin_note);

        // Tidak bisa menyetujui klaim lain (atau klaim yang sama) lagi
        $this->actingAs($admin)
            ->post(route('admin.claims.approve', $claim2))
            ->assertSessionHasErrors('status');

        $this->assertSame(1, Claim::where('item_report_id', $report->id)->where('status', ClaimStatus::Approved->value)->count());
        $this->assertSame(1, AdminActivityLog::where('action', 'claim.approved')->count());
        $this->assertSame(1, AdminActivityLog::where('action', 'claim.auto_rejected')->count());
    }

    public function test_admin_can_mark_report_returned_only_after_claim_approved(): void
    {
        $admin = User::factory()->admin()->create();
        $reportWithoutApprovedClaim = ItemReport::factory()->found()->published()->create();
        Claim::factory()->for($reportWithoutApprovedClaim, 'itemReport')->create(['status' => ClaimStatus::Submitted]);

        $this->actingAs($admin)
            ->post(route('admin.reports.return', $reportWithoutApprovedClaim))
            ->assertSessionHasErrors('status');

        $this->assertSame(ReportStatus::Published, $reportWithoutApprovedClaim->fresh()->status);

        // Dengan klaim approved, admin dapat mengonfirmasi serah terima -> returned
        $reportWithApprovedClaim = ItemReport::factory()->found()->published()->create();
        $approvedClaim = Claim::factory()->for($reportWithApprovedClaim, 'itemReport')->approved()->create();

        $this->actingAs($admin)
            ->post(route('admin.reports.return', $reportWithApprovedClaim))
            ->assertRedirect(route('admin.reports.show', $reportWithApprovedClaim));

        $this->assertSame(ReportStatus::Returned, $reportWithApprovedClaim->fresh()->status);
        $this->assertDatabaseHas('admin_activity_logs', [
            'actor_id' => $admin->id,
            'action' => 'report.returned',
            'entity_id' => $reportWithApprovedClaim->id,
        ]);
        $this->assertSame(1, Notification::where('user_id', $reportWithApprovedClaim->user_id)->count());
        $this->assertSame(1, Notification::where('user_id', $approvedClaim->claimant_id)->count());

        // Tidak dapat ditandai returned dua kali
        $this->actingAs($admin)
            ->post(route('admin.reports.return', $reportWithApprovedClaim))
            ->assertSessionHasErrors('status');
    }
}
