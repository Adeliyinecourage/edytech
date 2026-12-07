@extends('layouts.admin', ['pageTitle' => 'Dashboard'])

@section('content')
@php use App\Enums\BookingStatus; @endphp

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    @foreach ($stats as $label => $value)
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">{{ $label }}</p>
            <p class="mt-1 text-3xl font-bold">{{ $value }}</p>
        </div>
    @endforeach
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-3">
    <section class="rounded-xl bg-white p-5 shadow-sm lg:col-span-2">
        <h2 class="font-semibold">Latest bookings</h2>
        <div class="mt-3 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-slate-500"><tr><th class="py-2 pr-4">Reference</th><th class="pr-4">Customer</th><th class="pr-4">Device</th><th>Status</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                @forelse ($latestBookings as $b)
                    <tr>
                        <td class="py-2 pr-4 font-mono"><a href="{{ route('admin.bookings.show', $b) }}" class="text-blue-600 hover:underline">{{ $b->reference }}</a></td>
                        <td class="pr-4">{{ $b->customer_name }}</td>
                        <td class="pr-4">{{ $b->device_brand }} {{ $b->device_model }}</td>
                        <td><span class="rounded-full px-2 py-0.5 text-xs {{ $b->status->badgeClasses() }}">{{ $b->status->label() }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-4 text-slate-500">No bookings yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="font-semibold">Bookings by status</h2>
        <ul class="mt-3 space-y-2 text-sm">
            @foreach (BookingStatus::cases() as $case)
                <li class="flex justify-between"><span>{{ $case->label() }}</span><span class="font-medium">{{ $statusCounts[$case->value] ?? 0 }}</span></li>
            @endforeach
        </ul>
    </section>
</div>

@if ($recentActivity->isNotEmpty())
    <section class="mt-6 rounded-xl bg-white p-5 shadow-sm">
        <h2 class="font-semibold">Recent activity</h2>
        <ul class="mt-3 divide-y divide-slate-100 text-sm">
            @foreach ($recentActivity as $log)
                <li class="flex justify-between py-2">
                    <span>{{ $log->user?->name ?? 'System' }} &middot; {{ $log->action }}</span>
                    <span class="text-slate-500">{{ $log->created_at->diffForHumans() }}</span>
                </li>
            @endforeach
        </ul>
    </section>
@endif
@endsection
