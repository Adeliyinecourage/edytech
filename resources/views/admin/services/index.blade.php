@extends('layouts.admin', ['pageTitle' => 'Services'])

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search services" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">Search</button>
    </form>
    @can('create services')
        <a href="{{ route('admin.services.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">New service</a>
    @endcan
</div>

<div class="overflow-x-auto rounded-xl bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 text-slate-500">
            <tr><th class="px-4 py-3">Title</th><th class="px-4">Category</th><th class="px-4">Published</th><th class="px-4">Featured</th><th class="px-4"></th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        @forelse ($services as $service)
            <tr>
                <td class="px-4 py-3 font-medium">{{ $service->title }}</td>
                <td class="px-4">{{ $service->category->name }}</td>
                <td class="px-4">{{ $service->is_published ? 'Yes' : 'Draft' }}</td>
                <td class="px-4">{{ $service->is_featured ? 'Yes' : '' }}</td>
                <td class="px-4 text-right">
                    @can('edit services')<a href="{{ route('admin.services.edit', $service) }}" class="text-blue-600 hover:underline">Edit</a>@endcan
                    @can('delete services')
                        <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="ml-3 inline" onsubmit="return confirm('Archive this service?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Archive</button>
                        </form>
                    @endcan
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-4 py-6 text-slate-500">No services found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $services->links() }}</div>
@endsection
