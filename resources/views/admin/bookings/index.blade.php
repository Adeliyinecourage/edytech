@extends('layouts.admin', ['pageTitle' => 'Bookings & Enquiries'])

@section('content')
<div class="mb-6"><p class="text-sm text-slate-500">Repair operations</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Bookings & enquiries</h1><p class="mt-1 text-sm text-slate-500">Review customer requests and track each repair enquiry.</p></div>
<div class="mb-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
    <form method="GET" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Reference, name, phone, model" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white">
        <select name="status" class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm"><option value="">All statuses</option>@foreach ($statuses as $value => $label)<option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>@endforeach</select>
        <label class="text-xs font-medium text-slate-500">From<input type="date" name="from" value="{{ request('from') }}" class="mt-1 block w-full rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-700"></label>
        <label class="text-xs font-medium text-slate-500">To<input type="date" name="to" value="{{ request('to') }}" class="mt-1 block w-full rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-700"></label>
        <div class="flex items-end gap-2"><button class="flex-1 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Filter</button><a href="{{ route('admin.bookings.index') }}" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</a></div>
    </form>
</div>
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4"><div><h2 class="font-semibold text-slate-900">All repair requests</h2><p class="text-xs text-slate-500">{{ $bookings->total() }} total records</p></div></div>
    <div class="overflow-x-auto"><table class="w-full min-w-[900px] text-left text-sm">
        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3.5 font-semibold">Reference</th><th class="px-4 py-3.5 font-semibold">Customer</th><th class="px-4 py-3.5 font-semibold">Device / service</th><th class="px-4 py-3.5 font-semibold">Status</th><th class="px-4 py-3.5 font-semibold">Assigned to</th><th class="px-5 py-3.5 font-semibold">Received</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
        @forelse ($bookings as $b)
            <tr class="hover:bg-slate-50/70">
                <td class="px-5 py-4"><a href="{{ route('admin.bookings.show', $b) }}" class="font-mono font-semibold text-blue-600 hover:text-blue-800">{{ $b->reference }}</a></td>
                <td class="px-4 py-4"><p class="font-semibold text-slate-900">{{ $b->customer_name }}</p><p class="text-xs text-slate-500">{{ $b->phone }}</p></td>
                <td class="px-4 py-4"><p class="font-medium text-slate-800">{{ $b->device_brand }} {{ $b->device_model }}</p><p class="text-xs text-slate-500">{{ $b->service?->title ?? 'Not specified' }}</p></td>
                <td class="px-4 py-4"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $b->status->badgeClasses() }}">{{ $b->status->label() }}</span></td>
                <td class="px-4 py-4 text-slate-600">{{ $b->assignee?->name ?? 'Unassigned' }}</td>
                <td class="px-5 py-4 whitespace-nowrap text-slate-500">{{ $b->created_at->format('d M Y, H:i') }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-5 py-14 text-center"><p class="font-semibold text-slate-800">No bookings found</p><p class="mt-1 text-sm text-slate-500">Try adjusting your search or filters.</p></td></tr>
        @endforelse
        </tbody></table></div>
    @if ($bookings->hasPages())<div class="border-t border-slate-100 px-5 py-4">{{ $bookings->links() }}</div>@endif
</div>
@endsection