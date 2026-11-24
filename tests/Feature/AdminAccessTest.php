<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Kriteria selesai Tahap 3:
 * - guest tidak dapat membuka dashboard privat / area admin
 * - user biasa tidak dapat membuka route admin
 * - admin dapat membuka dashboard admin
 * - navigasi menyesuaikan role
 */
class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin_area(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_regular_user_gets_forbidden_on_admin_area(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_open_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_new_user_has_user_role_by_default(): void
    {
        $user = User::factory()->create();

        $this->assertSame(UserRole::User, $user->role);
        $this->assertFalse($user->isAdmin());
    }

    public function test_role_cannot_be_mass_assigned(): void
    {
        $user = User::create([
            'name' => 'Penyusup',
            'email' => 'penyusup@example.test',
            'password' => 'RahasiaUji123!',
            'role' => UserRole::Admin->value,
        ]);

        $this->assertSame(UserRole::User, $user->fresh()->role);
        $this->assertFalse($user->fresh()->isAdmin());
    }

    public function test_admin_link_is_visible_only_for_admin(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertDontSee(route('admin.dashboard'), false);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertSee(route('admin.dashboard'), false);
    }

    public function test_guest_login_page_shows_public_navigation(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee(route('register'), false)
            ->assertSee('Beranda');
    }
}
