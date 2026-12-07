<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    private function staff(string $role, array $attrs = []): User
    {
        $user = User::factory()->create($attrs);
        $user->assignRole($role);

        return $user;
    }

    private function booking(array $overrides = []): Booking
    {
        return Booking::create(array_merge([
            'reference' => 'EDY-2026-'.str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT),
            'customer_name' => 'Ama', 'phone' => '0240000000', 'device_brand' => 'Apple',
            'device_model' => 'iPhone', 'problem_description' => 'Broken screen here.',
            'preferred_contact_method' => 'phone', 'status' => BookingStatus::New,
        ], $overrides));
    }

    public function test_guests_are_sent_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.bookings.index'))->assertRedirect(route('admin.login'));
    }

    public function test_user_without_role_cannot_use_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_login_works_for_staff_and_rejects_deactivated_accounts(): void
    {
        $active = $this->staff('Administrator', ['email' => 'a@example.com', 'password' => 'secret-pass-1']);
        $this->staff('Administrator', ['email' => 'b@example.com', 'password' => 'secret-pass-1', 'is_active' => false]);

        $this->post(route('admin.login.attempt'), ['email' => 'b@example.com', 'password' => 'secret-pass-1'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post(route('admin.login.attempt'), ['email' => 'a@example.com', 'password' => 'secret-pass-1'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($active);
    }

    public function test_login_is_rate_limited(): void
    {
        $this->staff('Administrator', ['email' => 'a@example.com', 'password' => 'secret-pass-1']);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('admin.login.attempt'), ['email' => 'a@example.com', 'password' => 'wrong']);
        }

        // Even the correct password is refused once the limit is hit.
        $this->post(route('admin.login.attempt'), ['email' => 'a@example.com', 'password' => 'secret-pass-1'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_content_manager_cannot_see_bookings_but_can_manage_services(): void
    {
        $user = $this->staff('Content Manager');

        $this->actingAs($user)->get(route('admin.bookings.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.services.index'))->assertOk();
    }

    public function test_content_manager_can_create_service_but_not_delete_it(): void
    {
        $user = $this->staff('Content Manager');
        $category = ServiceCategory::create(['name' => 'Cat', 'slug' => 'cat']);

        $this->actingAs($user)->post(route('admin.services.store'), [
            'service_category_id' => $category->id,
            'title' => 'New Thing',
            'short_description' => 'Short.',
        ])->assertRedirect(route('admin.services.index'));

        $service = Service::where('slug', 'new-thing')->firstOrFail();

        $this->actingAs($user)->delete(route('admin.services.destroy', $service))->assertForbidden();
        $this->assertNotSoftDeleted($service);
    }

    public function test_user_without_publish_permission_cannot_publish(): void
    {
        $user = $this->staff('Repair Manager'); // has view services only
        $category = ServiceCategory::create(['name' => 'Cat', 'slug' => 'cat']);

        $this->actingAs($user)->post(route('admin.services.store'), [
            'service_category_id' => $category->id, 'title' => 'X', 'short_description' => 's', 'is_published' => 1,
        ])->assertForbidden(); // lacks create permission entirely
    }

    public function test_support_staff_only_see_bookings_assigned_to_them(): void
    {
        $user = $this->staff('Support Staff');
        $mine = $this->booking(['reference' => 'EDY-2026-00001', 'assigned_to' => $user->id]);
        $other = $this->booking(['reference' => 'EDY-2026-00002']);

        $this->actingAs($user)->get(route('admin.bookings.index'))
            ->assertSee('EDY-2026-00001')->assertDontSee('EDY-2026-00002');

        $this->actingAs($user)->get(route('admin.bookings.show', $mine))->assertOk();
        $this->actingAs($user)->get(route('admin.bookings.show', $other))->assertForbidden();
    }

    public function test_status_change_is_recorded_in_history_and_audit_log(): void
    {
        $user = $this->staff('Repair Manager');
        $booking = $this->booking();

        $this->actingAs($user)->post(route('admin.bookings.status', $booking), ['status' => 'contacted', 'note' => 'Called'])
            ->assertRedirect();

        $this->assertSame(BookingStatus::Contacted, $booking->fresh()->status);
        $this->assertDatabaseHas('booking_status_history', [
            'booking_id' => $booking->id, 'from_status' => 'new', 'to_status' => 'contacted', 'user_id' => $user->id,
        ]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'booking.status_changed', 'user_id' => $user->id]);
    }

    public function test_internal_notes_never_appear_on_public_pages(): void
    {
        $user = $this->staff('Repair Manager');
        $booking = $this->booking();

        $this->actingAs($user)->post(route('admin.bookings.notes', $booking), ['body' => 'SECRET-INTERNAL-NOTE']);
        auth()->logout();

        foreach (['home', 'services.index', 'faqs.index', 'contact.create'] as $route) {
            $this->get(route($route))->assertDontSee('SECRET-INTERNAL-NOTE');
        }
    }

    public function test_super_administrator_passes_every_gate(): void
    {
        $user = $this->staff('Super Administrator');

        $this->actingAs($user)->get(route('admin.bookings.index'))->assertOk();
        $this->actingAs($user)->get(route('admin.faqs.index'))->assertOk();
        $this->actingAs($user)->get(route('admin.dashboard'))->assertOk();
    }
}
