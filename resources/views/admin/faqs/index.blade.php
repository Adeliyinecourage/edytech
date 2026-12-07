@extends('layouts.admin', ['pageTitle' => 'FAQs'])

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search questions" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="category" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All categories</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected((int) request('category') === $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        <button class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">Filter</button>
    </form>
    @can('create faqs')
        <a href="{{ route('admin.faqs.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">New FAQ</a>
    @endcan
</div>

<div class="overflow-x-auto rounded-xl bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 text-slate-500">
            <tr><th class="px-4 py-3">Question</th><th class="px-4">Category</th><th class="px-4">Published</th><th class="px-4">Featured</th><th class="px-4"></th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        @forelse ($faqs as $faq)
            <tr>
                <td class="px-4 py-3">{{ $faq->question }}</td>
                <td class="px-4">{{ $faq->category->name }}</td>
                <td class="px-4">{{ $faq->is_published ? 'Yes' : 'Draft' }}</td>
                <td class="px-4">{{ $faq->is_featured ? 'Yes' : '' }}</td>
                <td class="px-4 text-right">
                    @can('edit faqs')<a href="{{ route('admin.faqs.edit', $faq) }}" class="text-blue-600 hover:underline">Edit</a>@endcan
                    @can('delete faqs')
                        <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" class="ml-3 inline" onsubmit="return confirm('Delete this FAQ?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Delete</button>
                        </form>
                    @endcan
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-4 py-6 text-slate-500">No FAQs found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $faqs->links() }}</div>
@endsection
