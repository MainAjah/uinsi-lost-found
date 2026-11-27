<?php

namespace Tests\Feature;

use App\Models\ItemReport;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_notifications(): void
    {
        $notification = Notification::factory()->create();

        $this->get(route('notifications.index'))->assertRedirect(route('login'));
        $this->post(route('notifications.read', $notification))->assertRedirect(route('login'));
        $this->post(route('notifications.read-all'))->assertRedirect(route('login'));
    }

    public function test_user_sees_only_own_notifications_and_can_mark_read(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $notifA1 = Notification::factory()->for($userA)->create(['title' => 'Notif A1', 'read_at' => null]);
        $notifA2 = Notification::factory()->for($userA)->create(['title' => 'Notif A2', 'read_at' => null]);
        $notifB = Notification::factory()->for($userB)->create(['title' => 'Notif B', 'read_at' => null]);

        $this->actingAs($userA)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Notif A1')
            ->assertDontSee('Notif B');

        // Tidak boleh menandai notifikasi milik orang lain
        $this->actingAs($userA)
            ->post(route('notifications.read', $notifB))
            ->assertForbidden();

        // Tandai satu dibaca
        $this->actingAs($userA)
            ->post(route('notifications.read', $notifA1))
            ->assertRedirect(route('notifications.index'));

        $this->assertNotNull($notifA1->fresh()->read_at);
        $this->assertNull($notifA2->fresh()->read_at);

        // Tandai semua dibaca
        $this->actingAs($userA)
            ->post(route('notifications.read-all'))
            ->assertRedirect(route('notifications.index'));

        $this->assertNotNull($notifA2->fresh()->read_at);
        $this->assertNull($notifB->fresh()->read_at);
    }

    public function test_report_moderation_creates_in_app_notification(): void
    {
        $admin = User::factory()->admin()->create();
        $owner = User::factory()->create();
        $report = ItemReport::factory()->for($owner)->create(['title' => 'Jaket Almamater']);

        $this->actingAs($admin)
            ->post(route('admin.reports.approve', $report))
            ->assertRedirect();

        $this->assertDatabaseHas('notifications', [
            'user_id' => $owner->id,
            'title' => 'Laporan Dipublikasikan',
        ]);
    }
}
