<x-mail::message>
# New website message

**From:** {{ $contact->name }} ({{ $contact->email }})<br>
**Phone:** {{ $contact->phone ?: 'Not provided' }}<br>
**Subject:** {{ $contact->subject }}

{{ $contact->message }}

Reply to this email to answer the sender directly.
</x-mail::message>
