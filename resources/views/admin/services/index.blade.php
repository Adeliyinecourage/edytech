@extends('layouts.admin', ['pageTitle' => 'Services'])

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <p class="text-sm text-slate-500">Website content</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Services</h1>
        <p class="mt-1 text-sm text-slate-500">Manage the repair and microsoldering services visitors can explore.</p>
    </div>
    @can('create services')
        <a href="{{ route('admin.services.create') }}" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">+ New service</a>
    @endcan
</div>
<div class="mb-5 grid gap-4 sm:grid-cols-2">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-medium text-slate-500">Services in this list</p><p class="mt-2 text-3xl font-bold text-slate-900">{{ $services->total() }}</p></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-medium text-slate-500">Current page</p><p class="mt-2 text-3xl font-bold text-slate-900">{{ $services->currentPage() }} <span class="text-base font-medium text-slate-400">/ {{ max(1, $services->lastPage()) }}</span></p></div>
</div>
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between">
        <div><h2 class="font-semibold text-slate-900">All services</h2><p class="text-xs text-slate-500">Search, edit or archive a service.</p></div>
        <form method="GET" class="flex gap-2">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search services..." class="min-w-0 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm outline-none focus:border-blue-500 focus:bg-white">
            <button class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Search</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3.5 font-semibold">Service</th><th class="px-4 py-3.5 font-semibold">Category</th><th class="px-4 py-3.5 font-semibold">Visibility</th><th class="px-4 py-3.5 font-semibold">Homepage</th><th class="px-5 py-3.5 text-right font-semibold">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($services as $service)
                <tr class="hover:bg-slate-50/70">
                    <td class="px-5 py-4"><p class="font-semibold text-slate-900">{{ $service->title }}</p><p class="mt-0.5 text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($service->short_description, 76) }}</p></td>
                    <td class="px-4 py-4 text-slate-600">{{ $service->category->name }}</td>
                    <td class="px-4 py-4"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $service->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $service->is_published ? 'Published' : 'Draft' }}</span></td>
                    <td class="px-4 py-4 text-slate-600">{{ $service->is_featured ? 'Featured' : '—' }}</td>
                    <td class="px-5 py-4 text-right whitespace-nowrap">
                        @can('edit services')<a href="{{ route('admin.services.edit', $service) }}" class="font-semibold text-blue-600 hover:text-blue-800">Edit</a>@endcan
                        @can('delete services')
                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="ml-3 inline" onsubmit="return confirm('Archive this service?')">@csrf @method('DELETE')<button class="font-semibold text-rose-600 hover:text-rose-800">Archive</button></form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-14 text-center"><p class="font-semibold text-slate-800">No services found</p><p class="mt-1 text-sm text-slate-500">Try a different search or add your first service.</p></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($services->hasPages())<div class="border-t border-slate-100 px-5 py-4">{{ $services->links() }}</div>@endif
</div>
@endsection