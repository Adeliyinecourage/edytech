<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Requires the GD extension (UploadedFile::fake()->image). */
class UploadsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    private function staff(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    private function servicePayload(array $overrides = []): array
    {
        $category = ServiceCategory::firstOrCreate(['slug' => 'cat'], ['name' => 'Cat']);

        return array_merge([
            'service_category_id' => $category->id,
            'title' => 'Screen Repair',
            'short_description' => 'Short.',
        ], $overrides);
    }

    public function test_service_image_is_stored_on_the_public_disk(): void
    {
        $this->actingAs($this->staff('Content Manager'))
            ->post(route('admin.services.store'), $this->servicePayload(['main_image' => UploadedFile::fake()->image('a.jpg', 800, 600)]))
            ->assertRedirect(route('admin.services.index'));

        $service = Service::firstOrFail();
        $this->assertStringStartsWith('services/', $service->main_image);
        Storage::disk('public')->assertExists($service->main_image);
    }

    public function test_replacing_a_service_image_deletes_the_old_file(): void
    {
        $user = $this->staff('Content Manager');
        $this->actingAs($user)->post(route('admin.services.store'), $this->servicePayload(['main_image' => UploadedFile::fake()->image('a.jpg')]));
        $service = Service::firstOrFail();
        $old = $service->main_image;

        $this->actingAs($user)->put(route('admin.services.update', $service), $this->servicePayload([
            'main_image' => UploadedFile::fake()->image('b.jpg'),
        ]))->assertRedirect(route('admin.services.index'));

        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($service->fresh()->main_image);
    }

    public function test_service_image_rejects_non_images_svg_and_oversized_dimensions(): void
    {
        $user = $this->staff('Content Manager');

        $this->actingAs($user)->post(route('admin.services.store'), $this->servicePayload([
            'main_image' => UploadedFile::fake()->create('notes.txt', 5, 'text/plain'),
        ]))->assertSessionHasErrors('main_image');

        $this->actingAs($user)->post(route('admin.services.store'), $this->servicePayload([
            'main_image' => UploadedFile::fake()->create('x.svg', 5, 'image/svg+xml'),
        ]))->assertSessionHasErrors('main_image');

        $this->actingAs($user)->post(route('admin.services.store'), $this->servicePayload([
            'main_image' => UploadedFile::fake()->image('huge.jpg', 3000, 3000),
        ]))->assertSessionHasErrors('main_image');

        $this->assertDatabaseCount('services', 0);
    }

    public function test_branding_upload_is_saved_replaced_and_validated(): void
    {
        $admin = $this->staff('Administrator');

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'company_name' => 'EdyTech',
            'header_logo' => UploadedFile::fake()->image('logo.png', 300, 100),
        ])->assertRedirect();

        $first = Setting::get('header_logo');
        $this->assertStringStartsWith('branding/', $first);
        Storage::disk('public')->assertExists($first);

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'company_name' => 'EdyTech',
            'header_logo' => UploadedFile::fake()->image('logo2.png', 300, 100),
        ]);

        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists(Setting::get('header_logo'));

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'company_name' => 'EdyTech',
            'footer_logo' => UploadedFile::fake()->create('logo.svg', 5, 'image/svg+xml'),
        ])->assertSessionHasErrors('footer_logo');
    }

    public function test_users_without_manage_settings_cannot_upload_branding(): void
    {
        $this->actingAs($this->staff('Content Manager'))->put(route('admin.settings.update'), [
            'company_name' => 'EdyTech',
            'header_logo' => UploadedFile::fake()->image('logo.png'),
        ])->assertForbidden();

        $this->assertNull(Setting::get('header_logo'));
    }
}
