<x-mail::message>
# Thank you, {{ $booking->customer_name }}

We have received your repair request. Please keep your reference number:

<x-mail::panel>
**{{ $booking->reference }}**
</x-mail::panel>

**Device:** {{ $booking->device_brand }} {{ $booking->device_model }}

@if ($confirmation)
{{ $confirmation }}

@else
Our team will review your request and contact you with the next steps.

@endif
Regards,<br>
{{ $company }}
</x-mail::message>
