<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingNote;
use App\Models\User;
use App\Services\BookingService;
use App\Services\Notifier;
use App\Support\Activity;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::with(['service', 'assignee'])
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($w) => $w->where('reference', 'like', $term)
                    ->orWhere('customer_name', 'like', $term)
                    ->orWhere('phone', 'like', $term)
                    ->orWhere('device_model', 'like', $term));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('service'), fn ($q) => $q->where('service_id', $request->integer('service')))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date('to')))
            // Support Staff only see bookings assigned to them.
            ->when(! $request->user()->can('assign bookings'), fn ($q) => $q->where('assigned_to', $request->user()->id))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'statuses' => BookingStatus::options(),
        ]);
    }

    public function show(Request $request, Booking $booking)
    {
        $this->authorizeAssignedOrManager($request, $booking);

        $booking->load(['service', 'customer.possibleDuplicateOf', 'assignee', 'notes.author', 'history.user']);

        return view('admin.bookings.show', [
            'booking' => $booking,
            'statuses' => BookingStatus::options(),
            'staff' => User::role(['Super Administrator', 'Administrator', 'Repair Manager', 'Support Staff'])
                ->where('is_active', true)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function updateStatus(Request $request, Booking $booking, BookingService $service, Notifier $notifier)
    {
        $this->authorizeAssignedOrManager($request, $booking);

        $data = $request->validate([
            'status' => ['required', Rule::enum(BookingStatus::class)],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $to = BookingStatus::from($data['status']);
        $from = $booking->status;
        $service->changeStatus($booking, $to, $request->user()->id, $data['note'] ?? null);

        // Only email the customer when the status really changed.
        if ($from !== $to) {
            Activity::log('booking.status_changed', $booking, ['from' => $from->value, 'to' => $to->value]);
            $notifier->bookingStatusChanged($booking->fresh(), $to);
        }

        return back()->with('status', 'Status updated.');
    }

    public function addNote(Request $request, Booking $booking)
    {
        $this->authorizeAssignedOrManager($request, $booking);

        $data = $request->validate(['body' => ['required', 'string', 'max:3000']]);

        BookingNote::create([
            'booking_id' => $booking->id,
            'user_id' => $request->user()->id,
            'body' => $data['body'],
        ]);

        return back()->with('status', 'Note added.');
    }

    public function assign(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'assigned_to' => ['nullable', Rule::exists('users', 'id')->where('is_active', true)],
        ]);

        $booking->update(['assigned_to' => $data['assigned_to'] ?? null]);
        Activity::log('booking.assigned', $booking, ['assigned_to' => $data['assigned_to'] ?? null]);

        return back()->with('status', 'Assignment updated.');
    }

    /**
     * Staff without the "assign bookings" permission can only open bookings that
     * are assigned to them.
     */
    private function authorizeAssignedOrManager(Request $request, Booking $booking): void
    {
        $user = $request->user();

        abort_unless(
            $user->can('assign bookings') || $booking->assigned_to === $user->id,
            403
        );
    }
}
