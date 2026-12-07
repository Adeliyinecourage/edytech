<x-mail::message>
# Update on {{ $booking->reference }}

Hello {{ $booking->customer_name }},

@switch($status)
@case(\App\Enums\BookingStatus::AppointmentScheduled)
Your appointment has been scheduled. We will confirm the details with you directly.
@break
@case(\App\Enums\BookingStatus::AwaitingDevice)
We are ready for your device. Please bring or send it to us, and quote your reference number.
@break
@case(\App\Enums\BookingStatus::Cancelled)
Your repair request has been cancelled. If this is unexpected, please get in touch.
@break
@default
The status of your request is now: {{ $status->label() }}.
@endswitch

@if ($phone)
Questions? Call us on {{ $phone }}.

@endif
Regards,<br>
{{ $company }}
</x-mail::message>
