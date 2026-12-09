<?php

namespace Tests\Feature;

use App\Enums\ReportStatus;
use App\Enums\ReportType;
use App\Models\Category;
use App\Models\ItemReport;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ItemReportTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(Category $category, Location $location, array $overrides = []): array
    {
        return array_merge([
            'type' => ReportType::Lost->value,
            'title' => 'Dompet Kulit Cokelat',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'location_detail' => 'Lantai 2 dekat tangga',
            'incident_date' => now()->subDay()->toDateString(),
            'description' => 'Dompet kulit warna cokelat berisi kartu mahasiswa.',
            'private_details' => 'Ada stiker kecil di bagian dalam.',
        ], $overrides);
    }

    private function minimalJpegWithExif(string $secretExifText = 'GPS_SECRET_COORD'): string
    {
        $jfif = "\xFF\xD8"
            ."\xFF\xE0\x00\x10JFIF\x00\x01\x01\x00\x00\x01\x00\x01\x00\x00";

        $exifPayload = "Exif\x00\x00".$secretExifText;
        $app1 = "\xFF\xE1".pack('n', 2 + strlen($exifPayload)).$exifPayload;

        $sosAndBody = "\xFF\xDA\x00\x08\x01\x01\x00\x00\x3F\x00\xFF\xD9";

        return $jfif.$app1.$sosAndBody;
    }

    public function test_guest_cannot_access_report_routes(): void
    {
        $report = ItemReport::factory()->create();

        $this->get(route('reports.index'))->assertRedirect(route('login'));
        $this->get(route('reports.create'))->assertRedirect(route('login'));
        $this->post(route('reports.store'), [])->assertRedirect(route('login'));
        $this->get(route('reports.show', $report))->assertRedirect(route('login'));
        $this->get(route('reports.edit', $report))->assertRedirect(route('login'));
        $this->put(route('reports.update', $report), [])->assertRedirect(route('login'));
        $this->delete(route('reports.destroy', $report))->assertRedirect(route('login'));
    }

    public function test_user_can_create_lost_and_found_reports_with_pending_review_status(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['is_active' => true]);
        $location = Location::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->post(route('reports.store'), $this->validPayload($category, $location, [
                'type' => ReportType::Lost->value,
                'status' => ReportStatus::Published->value, // percobaan manipulasi status
            ]))
            ->assertRedirect();

        $lostReport = ItemReport::where('user_id', $user->id)->where('type', ReportType::Lost->value)->firstOrFail();
        $this->assertSame(ReportStatus::PendingReview, $lostReport->status);

        $this->actingAs($user)
            ->post(route('reports.store'), $this->validPayload($category, $location, [
                'type' => ReportType::Found->value,
                'title' => 'Kunci Motor Honda',
            ]))
            ->assertRedirect();

        $foundReport = ItemReport::where('user_id', $user->id)->where('type', ReportType::Found->value)->firstOrFail();
        $this->assertSame(ReportStatus::PendingReview, $foundReport->status);
    }

    public function test_brand_is_optional_validated_and_shown_on_own_report_detail(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['is_active' => true]);
        $location = Location::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->post(route('reports.store'), $this->validPayload($category, $location, [
                'brand' => 'Samsung',
            ]))
            ->assertRedirect();

        $report = ItemReport::where('user_id', $user->id)->firstOrFail();
        $this->assertSame('Samsung', $report->brand);

        $this->actingAs($user)
            ->get(route('reports.show', $report))
            ->assertOk()
            ->assertSee('Merek')
            ->assertSee('Samsung');

        $this->actingAs($user)
            ->post(route('reports.store'), $this->validPayload($category, $location, [
                'brand' => str_repeat('a', 81),
            ]))
            ->assertSessionHasErrors(['brand']);
    }

    public function test_pending_review_reports_are_not_publicly_visible(): void
    {
        $user = User::factory()->create();
        $pending = ItemReport::factory()->for($user)->create([
            'status' => ReportStatus::PendingReview,
        ]);
        $published = ItemReport::factory()->for($user)->published()->create();

        $visibleIds = ItemReport::publiclyVisible()->pluck('id')->all();

        $this->assertNotContains($pending->id, $visibleIds);
        $this->assertContains($published->id, $visibleIds);
    }

    public function test_user_only_sees_their_own_reports_in_index(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $ownReport = ItemReport::factory()->for($userA)->create(['title' => 'Laporan Milik A']);
        $otherReport = ItemReport::factory()->for($userB)->create(['title' => 'Laporan Milik B']);

        $response = $this->actingAs($userA)->get(route('reports.index'));

        $response->assertOk();
        $response->assertSee($ownReport->title);
        $response->assertDontSee($otherReport->title);
    }

    public function test_required_fields_and_inactive_master_data_are_validated(): void
    {
        $user = User::factory()->create();
        $inactiveCategory = Category::factory()->create(['is_active' => false]);
        $inactiveLocation = Location::factory()->create(['is_active' => false]);
        $otherLocation = Location::factory()->create(['name' => 'Lainnya', 'is_active' => true]);
        $activeCategory = Category::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->post(route('reports.store'), [])
            ->assertSessionHasErrors(['type', 'title', 'category_id', 'location_id', 'incident_date', 'description']);

        $this->actingAs($user)
            ->post(route('reports.store'), $this->validPayload($inactiveCategory, $inactiveLocation, [
                'incident_date' => now()->addDay()->toDateString(),
            ]))
            ->assertSessionHasErrors(['category_id', 'location_id', 'incident_date']);

        $this->actingAs($user)
            ->post(route('reports.store'), $this->validPayload($activeCategory, $otherLocation, [
                'location_detail' => '',
            ]))
            ->assertSessionHasErrors(['location_detail']);
    }

    public function test_valid_photo_is_stored_with_uuid_name_and_stripped_exif(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $category = Category::factory()->create(['is_active' => true]);
        $location = Location::factory()->create(['is_active' => true]);

        $jpeg = UploadedFile::fake()->createWithContent(
            'kamera_hp.jpg',
            $this->minimalJpegWithExif('GPS_LAT_0_LON_117'),
        );

        $this->actingAs($user)
            ->post(route('reports.store'), $this->validPayload($category, $location, [
                'photo' => $jpeg,
            ]))
            ->assertRedirect();

        $report = ItemReport::where('user_id', $user->id)->firstOrFail();

        $this->assertNotNull($report->photo_path);
        $this->assertStringStartsWith('reports/', $report->photo_path);
        $this->assertStringEndsWith('.jpg', $report->photo_path);
        $this->assertStringNotContainsString('kamera_hp', $report->photo_path);

        Storage::disk('public')->assertExists($report->photo_path);

        $storedContents = Storage::disk('public')->get($report->photo_path);
        $this->assertStringNotContainsString('GPS_LAT_0_LON_117', $storedContents);
        $this->assertStringNotContainsString('Exif', $storedContents);
    }

    public function test_invalid_or_oversized_photo_upload_is_rejected(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $category = Category::factory()->create(['is_active' => true]);
        $location = Location::factory()->create(['is_active' => true]);

        $phpFile = UploadedFile::fake()->createWithContent('shell.php', '<?php echo "hi"; ?>');
        $this->actingAs($user)
            ->post(route('reports.store'), $this->validPayload($category, $location, [
                'photo' => $phpFile,
            ]))
            ->assertSessionHasErrors(['photo']);

        $fakeJpg = UploadedFile::fake()->createWithContent('spoofed.jpg', 'bukan-gambar-jpeg');
        $this->actingAs($user)
            ->post(route('reports.store'), $this->validPayload($category, $location, [
                'photo' => $fakeJpg,
            ]))
            ->assertSessionHasErrors(['photo']);

        $oversized = UploadedFile::fake()->create('besar.jpg', 2049, 'image/jpeg');
        $this->actingAs($user)
            ->post(route('reports.store'), $this->validPayload($category, $location, [
                'photo' => $oversized,
            ]))
            ->assertSessionHasErrors(['photo']);

        $this->assertDatabaseCount('item_reports', 0);
    }

    public function test_user_cannot_view_edit_update_or_delete_another_users_report(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = Category::factory()->create(['is_active' => true]);
        $location = Location::factory()->create(['is_active' => true]);

        $report = ItemReport::factory()->for($owner)->create([
            'category_id' => $category->id,
            'location_id' => $location->id,
            'status' => ReportStatus::PendingReview,
        ]);

        $this->actingAs($otherUser)->get(route('reports.show', $report))->assertForbidden();
        $this->actingAs($otherUser)->get(route('reports.edit', $report))->assertForbidden();
        $this->actingAs($otherUser)
            ->put(route('reports.update', $report), $this->validPayload($category, $location))
            ->assertForbidden();
        $this->actingAs($otherUser)->delete(route('reports.destroy', $report))->assertForbidden();
    }

    public function test_owner_can_update_and_soft_delete_pending_review_report_only(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $category = Category::factory()->create(['is_active' => true]);
        $location = Location::factory()->create(['is_active' => true]);

        $pending = ItemReport::factory()->for($owner)->create([
            'category_id' => $category->id,
            'location_id' => $location->id,
            'type' => ReportType::Lost,
            'status' => ReportStatus::PendingReview,
        ]);

        $this->actingAs($owner)
            ->get(route('reports.show', $pending))
            ->assertOk()
            ->assertSee($pending->private_details);

        $this->actingAs($owner)
            ->put(route('reports.update', $pending), $this->validPayload($category, $location, [
                'type' => ReportType::Found->value, // jenis tidak boleh berubah saat update
                'title' => 'Judul Diperbarui',
            ]))
            ->assertRedirect(route('reports.show', $pending));

        $pending->refresh();
        $this->assertSame('Judul Diperbarui', $pending->title);
        $this->assertSame(ReportType::Lost, $pending->type);

        $this->actingAs($owner)
            ->delete(route('reports.destroy', $pending))
            ->assertRedirect(route('reports.index'));

        $this->assertSoftDeleted('item_reports', ['id' => $pending->id]);

        $published = ItemReport::factory()->for($owner)->published()->create([
            'category_id' => $category->id,
            'location_id' => $location->id,
        ]);

        $this->actingAs($owner)->get(route('reports.edit', $published))->assertForbidden();
        $this->actingAs($owner)
            ->put(route('reports.update', $published), $this->validPayload($category, $location))
            ->assertForbidden();
        $this->actingAs($owner)->delete(route('reports.destroy', $published))->assertForbidden();
    }

    public function test_admin_can_view_any_users_report_detail(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $report = ItemReport::factory()->for($owner)->create([
            'private_details' => 'Nomor seri rahasia ABC-123',
        ]);

        $this->actingAs($admin)
            ->get(route('reports.show', $report))
            ->assertOk()
            ->assertSee('Nomor seri rahasia ABC-123');
    }
}
