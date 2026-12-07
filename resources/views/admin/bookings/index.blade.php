@extends('layouts.admin', ['pageTitle' => 'Bookings & Enquiries'])

@section('content')
<form method="GET" class="mb-4 flex flex-wrap items-end gap-2 text-sm">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Reference, name, phone, model" class="rounded-lg border border-slate-300 px-3 py-2">
    <select name="status" class="rounded-lg border border-slate-300 px-3 py-2">
        <option value="">All statuses</option>
        @foreach ($statuses as $value => $label)
            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    <label class="flex items-center gap-1">From <input type="date" name="from" value="{{ request('from') }}" class="rounded-lg border border-slate-300 px-2 py-2"></label>
    <label class="flex items-center gap-1">To <input type="date" name="to" value="{{ request('to') }}" class="rounded-lg border border-slate-300 px-2 py-2"></label>
    <button class="rounded-lg border border-slate-300 bg-white px-3 py-2">Filter</button>
</form>

<div class="overflow-x-auto rounded-xl bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 text-slate-500">
            <tr><th class="px-4 py-3">Reference</th><th class="px-4">Customer</th><th class="px-4">Device</th><th class="px-4">Service</th><th class="px-4">Status</th><th class="px-4">Assigned</th><th class="px-4">Received</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        @forelse ($bookings as $b)
            <tr>
                <td class="px-4 py-3 font-mono"><a href="{{ route('admin.bookings.show', $b) }}" class="text-blue-600 hover:underline">{{ $b->reference }}</a></td>
                <td class="px-4">{{ $b->customer_name }}<span class="block text-xs text-slate-500">{{ $b->phone }}</span></td>
                <td class="px-4">{{ $b->device_brand }} {{ $b->device_model }}</td>
                <td class="px-4">{{ $b->service?->title ?? 'Not specified' }}</td>
                <td class="px-4"><span class="rounded-full px-2 py-0.5 text-xs {{ $b->status->badgeClasses() }}">{{ $b->status->label() }}</span></td>
                <td class="px-4">{{ $b->assignee?->name ?? 'Unassigned' }}</td>
                <td class="px-4 text-slate-500">{{ $b->created_at->format('d M Y H:i') }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="px-4 py-6 text-slate-500">No bookings found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $bookings->links() }}</div>
@endsection
