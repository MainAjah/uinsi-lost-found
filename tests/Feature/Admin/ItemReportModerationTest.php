<?php

namespace Tests\Feature\Admin;

use App\Enums\ReportStatus;
use App\Models\AdminActivityLog;
use App\Models\ItemReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemReportModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_moderation_endpoints(): void
    {
        $report = ItemReport::factory()->create();

        $this->get(route('admin.reports.index'))->assertRedirect(route('login'));
        $this->get(route('admin.reports.show', $report))->assertRedirect(route('login'));
        $this->post(route('admin.reports.approve', $report))->assertRedirect(route('login'));
        $this->post(route('admin.reports.reject', $report), ['rejection_reason' => 'Alasan'])->assertRedirect(route('login'));
    }

    public function test_regular_user_cannot_access_moderation_endpoints(): void
    {
        $user = User::factory()->create();
        $report = ItemReport::factory()->create();

        $this->actingAs($user)->get(route('admin.reports.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.reports.show', $report))->assertForbidden();
        $this->actingAs($user)->post(route('admin.reports.approve', $report))->assertForbidden();
        $this->actingAs($user)
            ->post(route('admin.reports.reject', $report), ['rejection_reason' => 'Tidak layak'])
            ->assertForbidden();

        $this->assertSame(ReportStatus::PendingReview, $report->fresh()->status);
        $this->assertDatabaseCount('admin_activity_logs', 0);
    }

    public function test_admin_can_view_moderation_queue_and_private_reporter_details(): void
    {
        $admin = User::factory()->admin()->create();
        $reporter = User::factory()->create();

        $pending = ItemReport::factory()->for($reporter)->create([
            'title' => 'Laptop Tertinggal di Perpustakaan',
            'private_details' => 'Stiker fakultas di bagian bawah',
            'status' => ReportStatus::PendingReview,
        ]);

        $published = ItemReport::factory()->for($reporter)->published()->create([
            'title' => 'Botol Minum Biru',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee($pending->title)
            ->assertDontSee($published->title);

        $this->actingAs($admin)
            ->get(route('admin.reports.show', $pending))
            ->assertOk()
            ->assertSee($reporter->email)
            ->assertSee('Stiker fakultas di bagian bawah');
    }

    public function test_admin_can_approve_pending_report_and_record_activity_log(): void
    {
        $admin = User::factory()->admin()->create();
        $report = ItemReport::factory()->create([
            'status' => ReportStatus::PendingReview,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.reports.approve', $report))
            ->assertRedirect(route('admin.reports.show', $report));

        $report->refresh();

        $this->assertSame(ReportStatus::Published, $report->status);
        $this->assertSame($admin->id, $report->reviewed_by);
        $this->assertNotNull($report->reviewed_at);
        $this->assertNull($report->rejection_reason);

        $this->assertDatabaseHas('admin_activity_logs', [
            'actor_id' => $admin->id,
            'action' => 'report.approved',
            'entity_type' => $report->getMorphClass(),
            'entity_id' => $report->id,
        ]);
    }

    public function test_admin_can_reject_pending_report_with_mandatory_reason(): void
    {
        $admin = User::factory()->admin()->create();
        $report = ItemReport::factory()->create([
            'status' => ReportStatus::PendingReview,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.reports.reject', $report), [
                'rejection_reason' => 'Deskripsi terlalu singkat dan mengandung nomor telepon di teks publik.',
            ])
            ->assertRedirect(route('admin.reports.show', $report));

        $report->refresh();

        $this->assertSame(ReportStatus::Rejected, $report->status);
        $this->assertSame($admin->id, $report->reviewed_by);
        $this->assertNotNull($report->reviewed_at);
        $this->assertSame('Deskripsi terlalu singkat dan mengandung nomor telepon di teks publik.', $report->rejection_reason);

        $this->assertDatabaseHas('admin_activity_logs', [
            'actor_id' => $admin->id,
            'action' => 'report.rejected',
            'entity_type' => $report->getMorphClass(),
            'entity_id' => $report->id,
        ]);
    }

    public function test_reject_requires_rejection_reason(): void
    {
        $admin = User::factory()->admin()->create();
        $report = ItemReport::factory()->create([
            'status' => ReportStatus::PendingReview,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.reports.reject', $report), [
                'rejection_reason' => '   ',
            ])
            ->assertSessionHasErrors(['rejection_reason']);

        $report->refresh();

        $this->assertSame(ReportStatus::PendingReview, $report->status);
        $this->assertNull($report->reviewed_by);
        $this->assertSame(0, AdminActivityLog::count());
    }

    public function test_cannot_moderate_report_that_is_not_pending_review(): void
    {
        $admin = User::factory()->admin()->create();
        $published = ItemReport::factory()->published()->create();
        $rejected = ItemReport::factory()->rejected()->create([
            'rejection_reason' => 'Alasan awal',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.reports.approve', $published))
            ->assertSessionHasErrors(['status']);

        $this->actingAs($admin)
            ->post(route('admin.reports.reject', $published), [
                'rejection_reason' => 'Mencoba menolak yang sudah publik',
            ])
            ->assertSessionHasErrors(['status']);

        $this->actingAs($admin)
            ->post(route('admin.reports.approve', $rejected))
            ->assertSessionHasErrors(['status']);

        $this->assertSame(ReportStatus::Published, $published->fresh()->status);
        $this->assertSame(ReportStatus::Rejected, $rejected->fresh()->status);
        $this->assertSame('Alasan awal', $rejected->fresh()->rejection_reason);
        $this->assertSame(0, AdminActivityLog::count());
    }
}
