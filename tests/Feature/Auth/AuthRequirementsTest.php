<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Menguji kriteria selesai Tahap 2 pada PANDUAN_CODING_BERTAHAP:
 * - pengunjung tidak dapat membuka halaman privat
 * - password tersimpan dalam bentuk hash
 * - validasi email unik dan field wajib berfungsi
 */
class AuthRequirementsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_private_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_legacy_dashboard_redirects_authenticated_user_to_home(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertRedirect(route('home'));
    }

    public function test_password_is_stored_as_hash_not_plain_text(): void
    {
        $this->post('/register', [
            'name' => 'Pengguna Uji',
            'email' => 'uji.hash@example.test',
            'password' => 'RahasiaUji123!',
            'password_confirmation' => 'RahasiaUji123!',
        ]);

        $user = User::where('email', 'uji.hash@example.test')->firstOrFail();

        $this->assertNotSame('RahasiaUji123!', $user->password);
        $this->assertTrue(Hash::check('RahasiaUji123!', $user->password));
        $this->assertStringStartsWith('$2y$', $user->password);
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'sudah.ada@example.test']);

        $response = $this->post('/register', [
            'name' => 'Pengguna Baru',
            'email' => 'sudah.ada@example.test',
            'password' => 'RahasiaUji123!',
            'password_confirmation' => 'RahasiaUji123!',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertSame(1, User::where('email', 'sudah.ada@example.test')->count());
    }

    public function test_registration_validates_required_fields(): void
    {
        $response = $this->post('/register', [
            'name' => '',
            'email' => 'bukan-email',
            'password' => 'pendek',
            'password_confirmation' => 'beda',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertGuest();
    }
}
