<?php

namespace Tests\Feature\Database;

use App\Enums\ClaimStatus;
use App\Enums\ReportStatus;
use App\Enums\ReportType;
use App\Models\AdminActivityLog;
use App\Models\Category;
use App\Models\Claim;
use App\Models\ItemReport;
use App\Models\Location;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Kriteria selesai Tahap 4:
 * - foreign key dan relasi sesuai ERD
 * - data privat tidak terekspos secara tidak sengaja
 * - status tidak dapat diubah lewat mass assignment
 */
class DataModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_item_report_relations_are_correct(): void
    {
        $report = ItemReport::factory()->create();

        $this->assertInstanceOf(User::class, $report->user);
        $this->assertInstanceOf(Category::class, $report->category);
        $this->assertInstanceOf(Location::class, $report->location);
        $this->assertSame(ReportType::Lost, $report->type);
        $this->assertSame(ReportStatus::PendingReview, $report->status);
    }

    public function test_user_has_many_reports_and_claims(): void
    {
        $user = User::factory()->create();
        $report = ItemReport::factory()->create(['user_id' => $user->id]);
        $claim = Claim::factory()->create(['claimant_id' => $user->id]);

        $this->assertTrue($user->itemReports->contains($report));
        $this->assertTrue($user->claims->contains($claim));
    }

    public function test_claim_relations_are_correct(): void
    {
        $claim = Claim::factory()->create();

        $this->assertInstanceOf(ItemReport::class, $claim->itemReport);
        $this->assertInstanceOf(User::class, $claim->claimant);
        $this->assertSame(ClaimStatus::Submitted, $claim->status);
    }

    public function test_private_fields_are_hidden_from_serialization(): void
    {
        $report = ItemReport::factory()->create([
            'private_details' => 'Nomor seri RAHASIA-123',
        ]);

        $claim = Claim::factory()->create([
            'ownership_evidence' => 'Foto struk RAHASIA',
            'admin_note' => 'Catatan admin RAHASIA',
        ]);

        $reportJson = $report->toArray();
        $claimJson = $claim->toArray();

        $this->assertArrayNotHasKey('private_details', $reportJson);
        $this->assertArrayNotHasKey('ownership_evidence', $claimJson);
        $this->assertArrayNotHasKey('admin_note', $claimJson);
        $this->assertStringNotContainsString('RAHASIA', json_encode($reportJson));
        $this->assertStringNotContainsString('RAHASIA', json_encode($claimJson));
    }

    public function test_status_cannot_be_mass_assigned_on_report(): void
    {
        $user = User::factory()->create();

        $report = $user->itemReports()->create([
            'category_id' => Category::factory()->create()->id,
            'location_id' => Location::factory()->create()->id,
            'type' => ReportType::Lost->value,
            'title' => 'Dompet',
            'description' => 'Dompet kulit warna cokelat',
            'incident_date' => '2026-11-01',
            'status' => ReportStatus::Published->value,
        ]);

        $this->assertSame(ReportStatus::PendingReview, $report->fresh()->status);
        $this->assertNull($report->fresh()->reviewed_by);
    }

    public function test_status_cannot_be_mass_assigned_on_claim(): void
    {
        $claimant = User::factory()->create();

        $claim = $claimant->claims()->create([
            'item_report_id' => ItemReport::factory()->found()->published()->create()->id,
            'claim_reason' => 'Barang saya',
            'ownership_evidence' => 'Ada goresan di sudut',
            'status' => ClaimStatus::Approved->value,
        ]);

        $this->assertSame(ClaimStatus::Submitted, $claim->fresh()->status);
    }

    public function test_one_claim_per_user_per_report_is_enforced(): void
    {
        $report = ItemReport::factory()->found()->published()->create();
        $claimant = User::factory()->create();

        Claim::factory()->create([
            'item_report_id' => $report->id,
            'claimant_id' => $claimant->id,
        ]);

        $this->expectException(QueryException::class);

        Claim::factory()->create([
            'item_report_id' => $report->id,
            'claimant_id' => $claimant->id,
        ]);
    }

    public function test_publicly_visible_scope_excludes_non_public_statuses(): void
    {
        ItemReport::factory()->create();
        ItemReport::factory()->published()->create();
        ItemReport::factory()->returned()->create();
        ItemReport::factory()->rejected()->create();
        ItemReport::factory()->create(['status' => ReportStatus::Closed]);

        $this->assertSame(2, ItemReport::publiclyVisible()->count());
    }

    public function test_category_cannot_be_deleted_while_used_by_report(): void
    {
        $report = ItemReport::factory()->create();

        $this->expectException(QueryException::class);

        $report->category->delete();
    }

    public function test_notification_can_be_marked_as_read(): void
    {
        $notification = Notification::factory()->create();

        $this->assertNull($notification->read_at);
        $this->assertSame(1, Notification::unread()->count());

        $notification->markAsRead();

        $this->assertNotNull($notification->fresh()->read_at);
        $this->assertSame(0, Notification::unread()->count());
    }

    public function test_admin_activity_log_records_actor_and_entity(): void
    {
        $admin = User::factory()->admin()->create();
        $report = ItemReport::factory()->create();

        $log = AdminActivityLog::record($admin, 'report.approved', $report, ['status' => 'published']);

        $this->assertSame($admin->id, $log->actor_id);
        $this->assertSame($report->getMorphClass(), $log->entity_type);
        $this->assertSame($report->id, $log->entity_id);
        $this->assertSame(['status' => 'published'], $log->meta);
        $this->assertNotNull($log->created_at);
    }
}
