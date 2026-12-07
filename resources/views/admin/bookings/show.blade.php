@extends('layouts.admin', ['pageTitle' => 'Booking '.$booking->reference])

@section('content')
@php $input = 'mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm'; @endphp

<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <section class="rounded-xl bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="font-mono text-lg font-semibold">{{ $booking->reference }}</p>
                    <p class="text-sm text-slate-500">Received {{ $booking->created_at->format('d M Y H:i') }}</p>
                </div>
                <span class="rounded-full px-3 py-1 text-xs {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span>
            </div>

            <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                <div><dt class="text-slate-500">Customer</dt><dd class="font-medium">{{ $booking->customer_name }}</dd></div>
                <div><dt class="text-slate-500">Phone</dt><dd class="font-medium">{{ $booking->phone }}</dd></div>
                <div><dt class="text-slate-500">Email</dt><dd class="font-medium">{{ $booking->email ?: 'Not provided' }}</dd></div>
                <div><dt class="text-slate-500">Prefers contact by</dt><dd class="font-medium">{{ ucfirst($booking->preferred_contact_method) }}</dd></div>
                <div><dt class="text-slate-500">Device</dt><dd class="font-medium">{{ $booking->device_brand }} {{ $booking->device_model }}</dd></div>
                <div><dt class="text-slate-500">Service</dt><dd class="font-medium">{{ $booking->service?->title ?? 'Not specified' }}</dd></div>
                <div><dt class="text-slate-500">Preferred date</dt><dd class="font-medium">{{ $booking->preferred_date?->format('d M Y') ?? 'None' }}</dd></div>
                <div><dt class="text-slate-500">Linked repair job</dt><dd class="font-medium">{{ $booking->repair_job_ref ?? 'Not yet converted' }}</dd></div>
            </dl>

            <div class="mt-4 text-sm">
                <p class="text-slate-500">Problem described</p>
                <p class="mt-1 whitespace-pre-line">{{ $booking->problem_description }}</p>
            </div>

            @if ($booking->customer?->possibleDuplicateOf)
                <p class="mt-4 rounded-lg bg-amber-50 p-3 text-sm text-amber-800">
                    This phone number matches another customer record ({{ $booking->customer->possibleDuplicateOf->name }}) with a different name. Review before treating them as the same person.
                </p>
            @endif
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm">
            <h2 class="font-semibold">Internal notes <span class="text-xs font-normal text-slate-500">(never shown to customers)</span></h2>
            @can('update bookings')
                <form method="POST" action="{{ route('admin.bookings.notes', $booking) }}" class="mt-3">
                    @csrf
                    <textarea name="body" rows="3" required class="{{ $input }}" placeholder="Add a note"></textarea>
                    <button class="mt-2 rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Add note</button>
                </form>
            @endcan
            <ul class="mt-4 space-y-3 text-sm">
                @forelse ($booking->notes as $note)
                    <li class="rounded-lg bg-slate-50 p-3">
                        <p class="whitespace-pre-line">{{ $note->body }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $note->author?->name ?? 'Unknown' }} &middot; {{ $note->created_at->diffForHumans() }}</p>
                    </li>
                @empty
                    <li class="text-slate-500">No notes yet.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <div class="space-y-6">
        @can('update bookings')
            <section class="rounded-xl bg-white p-5 shadow-sm">
                <h2 class="font-semibold">Update status</h2>
                <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="mt-3 space-y-3">
                    @csrf
                    <select name="status" class="{{ $input }}">
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected($booking->status->value === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <input name="note" maxlength="255" placeholder="Optional note for the history" class="{{ $input }}">
                    <button class="w-full rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Save status</button>
                </form>
            </section>
        @endcan

        @can('assign bookings')
            <section class="rounded-xl bg-white p-5 shadow-sm">
                <h2 class="font-semibold">Assigned to</h2>
                <form method="POST" action="{{ route('admin.bookings.assign', $booking) }}" class="mt-3 space-y-3">
                    @csrf
                    <select name="assigned_to" class="{{ $input }}">
                        <option value="">Unassigned</option>
                        @foreach ($staff as $member)
                            <option value="{{ $member->id }}" @selected($booking->assigned_to === $member->id)>{{ $member->name }}</option>
                        @endforeach
                    </select>
                    <button class="w-full rounded-lg border border-slate-300 px-4 py-2 text-sm">Save assignment</button>
                </form>
            </section>
        @endcan

        <section class="rounded-xl bg-white p-5 shadow-sm">
            <h2 class="font-semibold">Status history</h2>
            <ul class="mt-3 space-y-3 text-sm">
                @foreach ($booking->history as $h)
                    <li>
                        <p>
                            @if ($h->from_status) {{ \App\Enums\BookingStatus::from($h->from_status)->label() }} &rarr; @endif
                            <span class="font-medium">{{ \App\Enums\BookingStatus::from($h->to_status)->label() }}</span>
                        </p>
                        <p class="text-xs text-slate-500">{{ $h->user?->name ?? 'Website' }} &middot; {{ $h->created_at->diffForHumans() }}@if ($h->note) &middot; {{ $h->note }}@endif</p>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
</div>
@endsection
