<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Service;
use App\Services\BookingService;
use App\Services\Notifier;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        return view('public.booking.create', [
            'services' => Service::published()->where('is_available', true)->ordered()->get(['id', 'title']),
            'selectedService' => $request->integer('service') ?: null,
        ]);
    }

    public function store(StoreBookingRequest $request, BookingService $bookings, Notifier $notifier)
    {
        $booking = $bookings->submit($request->validated());
        $notifier->bookingSubmitted($booking);

        // Only the reference is kept in the session; no customer data is exposed
        // through a guessable URL.
        return redirect()
            ->route('booking.thanks')
            ->with('booking_reference', $booking->reference);
    }

    public function thanks(Request $request)
    {
        $reference = $request->session()->get('booking_reference');

        if (! $reference) {
            return redirect()->route('booking.create');
        }

        return view('public.booking.thanks', ['reference' => $reference]);
    }
}
