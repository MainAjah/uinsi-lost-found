<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\ItemReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_regular_user_cannot_access_category_management(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $this->get(route('admin.categories.index'))->assertRedirect(route('login'));
        $this->post(route('admin.categories.store'), ['name' => 'Baru'])->assertRedirect(route('login'));

        $this->actingAs($user)->get(route('admin.categories.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.categories.create'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.categories.store'), ['name' => 'Baru'])->assertForbidden();
        $this->actingAs($user)->get(route('admin.categories.edit', $category))->assertForbidden();
        $this->actingAs($user)->put(route('admin.categories.update', $category), ['name' => 'Ubah'])->assertForbidden();
        $this->actingAs($user)->delete(route('admin.categories.destroy', $category))->assertForbidden();
    }

    public function test_admin_can_crud_categories_and_cannot_delete_used_category(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Aksesori Kampus',
                'description' => 'Jam tangan, kacamata, dll.',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category = Category::where('name', 'Aksesori Kampus')->firstOrFail();
        $this->assertTrue($category->is_active);

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'name' => 'Aksesori & Jam',
                'description' => 'Diperbarui',
                // is_active tidak dikirim -> false
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category->refresh();
        $this->assertSame('Aksesori & Jam', $category->name);
        $this->assertFalse($category->is_active);

        // Jika dipakai laporan, penghapusan ditolak
        ItemReport::factory()->create(['category_id' => $category->id]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertSessionHasErrors('category');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        // Kategori tanpa laporan dapat dihapus
        $unused = Category::factory()->create(['name' => 'Sementara']);
        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $unused))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $unused->id]);
    }

    public function test_category_used_by_soft_deleted_report_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'Kategori Arsip']);

        $report = ItemReport::factory()->create(['category_id' => $category->id]);
        $report->delete();

        $this->assertSoftDeleted('item_reports', ['id' => $report->id]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertSessionHasErrors('category');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        // Halaman daftar tetap dapat dibuka dan menghitung laporan terarsip.
        $this->actingAs($admin)
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Kategori Arsip');
    }
}
