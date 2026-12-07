<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Services\BookingReferenceGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'customer_name' => 'Ama Mensah',
            'phone' => '+233 24 000 0000',
            'email' => 'ama@example.com',
            'device_brand' => 'Apple',
            'device_model' => 'iPhone 13',
            'problem_description' => 'Phone does not charge anymore.',
            'preferred_contact_method' => 'phone',
        ], $overrides);
    }

    public function test_valid_submission_creates_booking_with_reference_and_history(): void
    {
        $response = $this->post(route('booking.store'), $this->payload());

        $response->assertRedirect(route('booking.thanks'));

        $booking = Booking::firstOrFail();
        $this->assertSame(sprintf('EDY-%d-00001', now()->year), $booking->reference);
        $this->assertSame(BookingStatus::New, $booking->status);
        $this->assertDatabaseHas('booking_status_history', ['booking_id' => $booking->id, 'to_status' => 'new']);
        $this->assertNotNull($booking->customer_id);
    }

    public function test_references_are_sequential_and_unique(): void
    {
        $generator = app(BookingReferenceGenerator::class);

        $refs = [$generator->next(2026), $generator->next(2026), $generator->next(2026), $generator->next(2027)];

        $this->assertSame(['EDY-2026-00001', 'EDY-2026-00002', 'EDY-2026-00003', 'EDY-2027-00001'], $refs);
    }

    public function test_thank_you_page_requires_a_fresh_submission(): void
    {
        $this->get(route('booking.thanks'))->assertRedirect(route('booking.create'));
    }

    public function test_honeypot_blocks_bots_and_saves_nothing(): void
    {
        $this->post(route('booking.store'), $this->payload(['website' => 'http://spam.example']))
            ->assertSessionHasErrors('website');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_validation_rejects_bad_input(): void
    {
        $this->post(route('booking.store'), $this->payload(['phone' => 'abc', 'problem_description' => 'short']))
            ->assertSessionHasErrors(['phone', 'problem_description']);

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_email_required_when_email_contact_preferred(): void
    {
        $this->post(route('booking.store'), $this->payload(['email' => null, 'preferred_contact_method' => 'email']))
            ->assertSessionHasErrors('email');
    }

    public function test_unpublished_service_cannot_be_booked(): void
    {
        $category = ServiceCategory::create(['name' => 'Cat', 'slug' => 'cat']);
        $service = Service::create([
            'service_category_id' => $category->id, 'title' => 'Hidden', 'slug' => 'hidden',
            'short_description' => 'x', 'is_published' => false,
        ]);

        $this->post(route('booking.store'), $this->payload(['service_id' => $service->id]))
            ->assertSessionHasErrors('service_id');
    }

    public function test_same_phone_and_name_reuses_customer(): void
    {
        $this->post(route('booking.store'), $this->payload());
        $this->post(route('booking.store'), $this->payload(['phone' => '(+233) 24-000-0000', 'customer_name' => 'ama mensah']));

        $this->assertDatabaseCount('customers', 1);
        $this->assertDatabaseCount('bookings', 2);
    }

    public function test_same_phone_different_name_creates_flagged_customer_without_merging(): void
    {
        $this->post(route('booking.store'), $this->payload());
        $this->post(route('booking.store'), $this->payload(['customer_name' => 'Kofi Boateng']));

        $this->assertDatabaseCount('customers', 2);

        $second = Customer::where('name', 'Kofi Boateng')->firstOrFail();
        $first = Customer::where('name', 'Ama Mensah')->firstOrFail();
        $this->assertSame($first->id, $second->possible_duplicate_of);
    }
}
