<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\BookingStatusHistory;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public function __construct(private BookingReferenceGenerator $references)
    {
    }

    /**
     * Save a public booking request: match or create the customer, generate the
     * reference and record the first status entry, all in one transaction.
     *
     * @param  array<string,mixed>  $data  Already validated input.
     */
    public function submit(array $data): Booking
    {
        // Two attempts: Laravel retries the closure if the transaction deadlocks.
        return DB::transaction(function () use ($data) {
            $customer = $this->matchOrCreateCustomer($data);

            $booking = Booking::create([
                'reference' => $this->references->next(),
                'customer_id' => $customer->id,
                'service_id' => $data['service_id'] ?? null,
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'email' => $data['email'] ?? null,
                'device_brand' => $data['device_brand'],
                'device_model' => $data['device_model'],
                'problem_description' => $data['problem_description'],
                'preferred_contact_method' => $data['preferred_contact_method'],
                'preferred_date' => $data['preferred_date'] ?? null,
                'status' => BookingStatus::New,
            ]);

            BookingStatusHistory::create([
                'booking_id' => $booking->id,
                'from_status' => null,
                'to_status' => BookingStatus::New->value,
                'note' => 'Submitted via website',
            ]);

            return $booking;
        }, 2);
    }

    /**
     * Conservative customer matching. We only reuse an existing record when the
     * normalised phone number AND the name (case-insensitive) both match exactly.
     * A phone match with a different name creates a new record flagged for staff
     * review; nothing is ever merged automatically.
     */
    private function matchOrCreateCustomer(array $data): Customer
    {
        $normalized = Customer::normalizePhone($data['phone']);

        $sameNumber = Customer::where('phone_normalized', $normalized)->get();

        $exact = $sameNumber->first(
            fn (Customer $c) => mb_strtolower(trim($c->name)) === mb_strtolower(trim($data['customer_name']))
        );

        if ($exact) {
            return $exact;
        }

        return Customer::create([
            'name' => $data['customer_name'],
            'phone' => $data['phone'],
            'phone_normalized' => $normalized,
            'email' => $data['email'] ?? null,
            'possible_duplicate_of' => $sameNumber->first()?->id,
        ]);
    }

    public function changeStatus(Booking $booking, BookingStatus $to, ?int $userId, ?string $note = null): void
    {
        if ($booking->status === $to) {
            return;
        }

        DB::transaction(function () use ($booking, $to, $userId, $note) {
            $from = $booking->status;
            $booking->update(['status' => $to]);

            BookingStatusHistory::create([
                'booking_id' => $booking->id,
                'from_status' => $from->value,
                'to_status' => $to->value,
                'user_id' => $userId,
                'note' => $note,
            ]);
        });
    }
}
