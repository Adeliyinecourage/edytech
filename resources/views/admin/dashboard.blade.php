@extends('layouts.admin', ['pageTitle' => 'Dashboard'])

@section('content')
@php
    use App\\Enums\\BookingStatus;
    $statStyles = [
        'Total bookings' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'icon' => 'bookings', 'note' => 'All repair requests received'],
        'New bookings' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'icon' => 'new', 'note' => 'Awaiting first review'],
        'Open bookings' => ['bg' => 'bg-violet-50', 'text' => 'text-violet-700', 'icon' => 'open', 'note' => 'Currently in progress'],
        'Unread messages' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'icon' => 'messages', 'note' => 'Customer messages to review'],
        'Published services' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'icon' => 'services', 'note' => 'Visible on the website'],
        'Published FAQs' => ['bg' => 'bg-cyan-50', 'text' => 'text-cyan-700', 'icon' => 'faqs', 'note' => 'Published help articles'],
    ];
@endphp

<div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">Workspace overview</p>
        <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Welcome back, {{ auth()->user()->name }}.</h2>
        <p class="mt-2 text-sm text-slate-500">Here’s what’s happening across your repair business today.</p>
    </div>
    <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
        View bookings
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
    </a>
</div>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    @foreach ($stats as $label => $value)
        @php $style = $statStyles[$label] ?? ['bg' => 'bg-slate-100', 'text' => 'text-slate-700', 'icon' => 'overview', 'note' => 'Live website data']; @endphp
        <article class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md sm:p-6">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
                    <p class="mt-3 text-3xl font-bold tracking-tight text-slate-950">{{ number_format($value) }}</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl {{ $style['bg'] }} {{ $style['text'] }}">
                    @if ($style['icon'] === 'bookings')
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18m-13 4h4"/></svg>
                    @elseif ($style['icon'] === 'new')
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v10m-5-5h10"/></svg>
                    @elseif ($style['icon'] === 'open')
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 12a8 8 0 1 0 2.3-5.7L4 8.5"/><path d="M4 4v4.5h4.5M12 8v4l3 2"/></svg>
                    @elseif ($style['icon'] === 'messages')
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H5l-2 2v-9.5A7.5 7.5 0 0 1 10.5 4H12a8 8 0 0 1 8 7.5Z"/><path d="M8 11h8m-8 3h5"/></svg>
                    @elseif ($style['icon'] === 'services')
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M9 4V2m6 2V2M9 22v-2m6 2v-2M4 9H2m2 6H2m20-6h-2m2 6h-2M9 9h6v6H9z"/></svg>
                    @else
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M9.6 9a2.5 2.5 0 1 1 4.2 1.8c-1.2 1.1-1.8 1.3-1.8 3m0 3h.01"/></svg>
                    @endif
                </span>
            </div>
            <p class="mt-4 border-t border-slate-100 pt-3 text-xs text-slate-400">{{ $style['note'] }}</p>
        </article>
    @endforeach
</div>

<div class="mt-8 grid gap-6 2xl:grid-cols-[minmax(0,1.7fr)_minmax(300px,.8fr)]">
    <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:px-6">
            <div>
                <h3 class="font-bold text-slate-900">Latest bookings</h3>
                <p class="mt-1 text-xs text-slate-500">The most recent repair requests from customers</p>
            </div>
            <a href="{{ route('admin.bookings.index') }}" class="text-xs font-semibold text-blue-700 hover:text-blue-900">All bookings <span aria-hidden="true">→</span></a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-left text-sm">
                <thead class="bg-slate-50/80 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    <tr><th class="px-5 py-3 sm:px-6">Booking</th><th class="px-4 py-3">Customer</th><th class="px-4 py-3">Device</th><th class="px-5 py-3 sm:px-6">Status</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @forelse ($latestBookings as $b)
                    <tr class="transition hover:bg-slate-50/80">
                        <td class="px-5 py-4 sm:px-6">
                            <a href="{{ route('admin.bookings.show', $b) }}" class="font-mono text-xs font-bold text-blue-700 hover:underline">{{ $b->reference }}</a>
                            <span class="mt-1 block text-[11px] text-slate-400">{{ $b->created_at->diffForHumans() }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <span class="font-semibold text-slate-800">{{ $b->customer_name }}</span>
                            <span class="mt-1 block text-xs text-slate-400">{{ $b->phone }}</span>
                        </td>
                        <td class="px-4 py-4 text-slate-600">{{ $b->device_brand }} {{ $b->device_model }}</td>
                        <td class="px-5 py-4 sm:px-6"><span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $b->status->badgeClasses() }}">{{ $b->status->label() }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-6 py-12 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18"/></svg>
                        </div>
                        <p class="mt-3 text-sm font-semibold text-slate-700">No bookings yet</p>
                        <p class="mt-1 text-xs text-slate-400">New repair requests will appear here.</p>
                    </td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
        <div>
            <h3 class="font-bold text-slate-900">Booking pipeline</h3>
            <p class="mt-1 text-xs text-slate-500">Current workload by status</p>
        </div>
        <div class="mt-5 space-y-4">
            @foreach (BookingStatus::cases() as $case)
                @php $count = (int) ($statusCounts[$case->value] ?? 0); $total = max(1, (int) array_sum($statusCounts->all())); @endphp
                <div>
                    <div class="mb-2 flex items-center justify-between gap-3 text-xs">
                        <span class="font-medium text-slate-600">{{ $case->label() }}</span>
                        <span class="font-bold tabular-nums text-slate-900">{{ $count }}</span>
                    </div>
                    <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-blue-500 transition-all" style="width: {{ min(100, ($count / $total) * 100) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
        <a href="{{ route('admin.bookings.index') }}" class="mt-6 inline-flex w-full items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-700 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700">Manage bookings</a>
    </section>
</div>

@if ($recentActivity->isNotEmpty())
    <section class="mt-6 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h3 class="font-bold text-slate-900">Recent activity</h3>
                <p class="mt-1 text-xs text-slate-500">A record of recent actions in the admin workspace</p>
            </div>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Latest updates</span>
        </div>
        <ul class="mt-4 divide-y divide-slate-100">
            @foreach ($recentActivity as $log)
                <li class="flex flex-wrap items-center justify-between gap-2 py-3 text-sm">
                    <div class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-xs font-bold text-slate-500">{{ strtoupper(substr($log->user?->name ?? 'S', 0, 1)) }}</span>
                        <span class="text-slate-600"><strong class="font-semibold text-slate-800">{{ $log->user?->name ?? 'System' }}</strong> · {{ $log->action }}</span>
                    </div>
                    <span class="text-xs text-slate-400">{{ $log->created_at->diffForHumans() }}</span>
                </li>
            @endforeach
        </ul>
    </section>
@endif
@endsection
