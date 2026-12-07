<x-mail::message>
# New booking {{ $booking->reference }}

**Customer:** {{ $booking->customer_name }}<br>
**Phone:** {{ $booking->phone }}<br>
**Email:** {{ $booking->email ?: 'Not provided' }}<br>
**Prefers contact by:** {{ ucfirst($booking->preferred_contact_method) }}<br>
**Device:** {{ $booking->device_brand }} {{ $booking->device_model }}<br>
**Service:** {{ $booking->service?->title ?? 'Not specified' }}<br>
**Preferred date:** {{ $booking->preferred_date?->format('d M Y') ?? 'None' }}

**Problem described:**

{{ $booking->problem_description }}

<x-mail::button :url="route('admin.bookings.show', $booking)">
Open booking
</x-mail::button>
</x-mail::message>
