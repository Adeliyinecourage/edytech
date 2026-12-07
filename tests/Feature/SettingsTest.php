<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    private function staff(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'company_name' => 'EdyTech',
            'whatsapp_number' => '+233 24 000 0000',
            'email' => 'hello@edytech.test',
            'hero_heading' => 'New headline',
        ], $overrides);
    }

    public function test_only_users_with_manage_settings_can_open_the_screen(): void
    {
        $this->actingAs($this->staff('Administrator'))->get(route('admin.settings.edit'))->assertOk();
        $this->actingAs($this->staff('Content Manager'))->get(route('admin.settings.edit'))->assertForbidden();
        $this->actingAs($this->staff('Support Staff'))->put(route('admin.settings.update'), $this->validPayload())->assertForbidden();
    }

    public function test_saving_updates_settings_and_the_public_site(): void
    {
        $this->actingAs($this->staff('Administrator'))
            ->put(route('admin.settings.update'), $this->validPayload())
            ->assertRedirect();

        $this->assertSame('New headline', Setting::get('hero_heading'));

        auth()->logout();
        $this->get(route('home'))->assertSee('New headline');
    }

    public function test_whatsapp_link_is_built_from_the_saved_number(): void
    {
        $this->actingAs($this->staff('Administrator'))
            ->put(route('admin.settings.update'), $this->validPayload(['whatsapp_default_message' => 'Hi there']));

        $this->assertSame('https://wa.me/233240000000?text=Hi%20there', Setting::whatsappUrl());
    }

    public function test_company_name_is_required_and_email_must_be_valid(): void
    {
        $this->actingAs($this->staff('Administrator'))
            ->put(route('admin.settings.update'), $this->validPayload(['company_name' => '', 'email' => 'not-an-email']))
            ->assertSessionHasErrors(['company_name', 'email']);
    }

    public function test_keys_outside_the_schema_cannot_be_written(): void
    {
        $this->actingAs($this->staff('Administrator'))
            ->put(route('admin.settings.update'), $this->validPayload(['app_key' => 'hacked', 'db_password' => 'x']));

        $this->assertNull(Setting::where('key', 'app_key')->first());
        $this->assertNull(Setting::where('key', 'db_password')->first());
    }

    public function test_changes_are_audited_without_storing_values(): void
    {
        $admin = $this->staff('Administrator');

        $this->actingAs($admin)->put(route('admin.settings.update'), $this->validPayload(['hero_heading' => 'Secret value 123']));

        $log = \App\Models\ActivityLog::where('action', 'settings.updated')->firstOrFail();
        $this->assertContains('hero_heading', $log->properties['keys']);
        $this->assertStringNotContainsString('Secret value 123', json_encode($log->properties));
    }

    public function test_saving_unchanged_values_does_not_write_an_audit_entry(): void
    {
        $admin = $this->staff('Administrator');
        $payload = $this->validPayload();

        $this->actingAs($admin)->put(route('admin.settings.update'), $payload);
        \App\Models\ActivityLog::where('action', 'settings.updated')->delete();

        $this->actingAs($admin)->put(route('admin.settings.update'), $payload);

        $this->assertDatabaseMissing('activity_logs', ['action' => 'settings.updated']);
    }
}
