<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Mail\BookingReceivedMail;
use App\Mail\BookingStatusMail;
use App\Mail\ContactMessageAlertMail;
use App\Mail\NewBookingAlertMail;
use App\Models\Booking;
use App\Models\Setting;
use App\Models\User;
use App\Services\Notifier;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Mail::fake();
    }

    private function bookingPayload(array $overrides = []): array
    {
        return array_merge([
            'customer_name' => 'Ama Mensah',
            'phone' => '0240000000',
            'email' => 'ama@example.com',
            'device_brand' => 'Apple',
            'device_model' => 'iPhone 13',
            'problem_description' => 'Phone does not charge anymore.',
            'preferred_contact_method' => 'phone',
        ], $overrides);
    }

    public function test_new_booking_emails_customer_and_staff(): void
    {
        Setting::put('notification_email', 'staff@edytech.test');

        $this->post(route('booking.store'), $this->bookingPayload());

        Mail::assertQueued(BookingReceivedMail::class, fn ($m) => $m->hasTo('ama@example.com'));
        Mail::assertQueued(NewBookingAlertMail::class, fn ($m) => $m->hasTo('staff@edytech.test'));
    }

    public function test_no_customer_email_is_sent_when_none_was_given(): void
    {
        Setting::put('notification_email', 'staff@edytech.test');

        $this->post(route('booking.store'), $this->bookingPayload(['email' => null]));

        Mail::assertNotQueued(BookingReceivedMail::class);
        Mail::assertQueued(NewBookingAlertMail::class);
    }

    public function test_staff_alert_falls_back_to_public_email(): void
    {
        Setting::put('email', 'public@edytech.test');

        $this->post(route('booking.store'), $this->bookingPayload());

        Mail::assertQueued(NewBookingAlertMail::class, fn ($m) => $m->hasTo('public@edytech.test'));
    }

    public function test_no_staff_alert_when_no_address_is_configured(): void
    {
        $this->post(route('booking.store'), $this->bookingPayload());

        Mail::assertNotQueued(NewBookingAlertMail::class);
        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_a_mail_failure_never_loses_the_booking(): void
    {
        Setting::put('notification_email', 'staff@edytech.test');

        // Make the mailer blow up, as a broken SMTP config would.
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP down'));

        $this->post(route('booking.store'), $this->bookingPayload())
            ->assertRedirect(route('booking.thanks'));

        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_contact_form_alerts_staff_with_reply_to_set(): void
    {
        Setting::put('notification_email', 'staff@edytech.test');

        $this->post(route('contact.store'), [
            'name' => 'Kofi', 'email' => 'kofi@example.com', 'subject' => "Hello\nthere", 'message' => 'A long enough message.',
        ]);

        Mail::assertQueued(ContactMessageAlertMail::class, function ($m) {
            return $m->hasTo('staff@edytech.test')
                && $m->hasReplyTo('kofi@example.com')
                && ! str_contains($m->envelope()->subject, "\n");
        });
    }

    public function test_status_emails_go_out_only_for_customer_facing_statuses(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Repair Manager');

        $this->post(route('booking.store'), $this->bookingPayload());
        $booking = Booking::firstOrFail();
        Mail::assertQueuedCount(1); // only the received mail (no staff address configured)

        $this->actingAs($user)->post(route('admin.bookings.status', $booking), ['status' => 'contacted']);
        Mail::assertNotQueued(BookingStatusMail::class);

        $this->actingAs($user)->post(route('admin.bookings.status', $booking), ['status' => 'appointment_scheduled']);
        Mail::assertQueued(BookingStatusMail::class, fn ($m) => $m->hasTo('ama@example.com') && $m->status === BookingStatus::AppointmentScheduled);
    }

    public function test_resaving_the_same_status_sends_no_email(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Repair Manager');

        $this->post(route('booking.store'), $this->bookingPayload());
        $booking = Booking::firstOrFail();

        $this->actingAs($user)->post(route('admin.bookings.status', $booking), ['status' => 'cancelled']);
        $this->actingAs($user)->post(route('admin.bookings.status', $booking), ['status' => 'cancelled']);

        Mail::assertQueuedCount(2); // received + one cancelled mail
    }

    public function test_notifier_lists_the_customer_facing_statuses(): void
    {
        $this->assertContains(BookingStatus::Cancelled, Notifier::CUSTOMER_STATUSES);
        $this->assertNotContains(BookingStatus::New, Notifier::CUSTOMER_STATUSES);
    }
}
