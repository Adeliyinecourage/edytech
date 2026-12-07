@extends('layouts.admin', ['pageTitle' => 'FAQs'])

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div><p class="text-sm text-slate-500">Website content</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Frequently asked questions</h1><p class="mt-1 text-sm text-slate-500">Keep customer answers clear, accurate and up to date.</p></div>
    @can('create faqs')<a href="{{ route('admin.faqs.create') }}" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">+ New FAQ</a>@endcan
</div>
<div class="mb-5 grid gap-4 sm:grid-cols-2">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-medium text-slate-500">FAQs in this list</p><p class="mt-2 text-3xl font-bold text-slate-900">{{ $faqs->total() }}</p></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-medium text-slate-500">Current page</p><p class="mt-2 text-3xl font-bold text-slate-900">{{ $faqs->currentPage() }} <span class="text-base font-medium text-slate-400">/ {{ max(1, $faqs->lastPage()) }}</span></p></div>
</div>
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-100 p-4"><h2 class="font-semibold text-slate-900">FAQ library</h2><p class="text-xs text-slate-500">Filter by category or search by question.</p>
        <form method="GET" class="mt-3 flex flex-col gap-2 sm:flex-row">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search questions..." class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm outline-none focus:border-blue-500 focus:bg-white">
            <select name="category" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700"><option value="">All categories</option>@foreach ($categories as $c)<option value="{{ $c->id }}" @selected((int) request('category') === $c->id)>{{ $c->name }}</option>@endforeach</select>
            <button class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Apply filters</button>
        </form>
    </div>
    <div class="divide-y divide-slate-100">
    @forelse ($faqs as $faq)
        <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between hover:bg-slate-50/70">
            <div class="min-w-0"><div class="flex flex-wrap items-center gap-2"><span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">{{ $faq->category->name }}</span><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $faq->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $faq->is_published ? 'Published' : 'Draft' }}</span>@if($faq->is_featured)<span class="text-xs font-medium text-amber-700">Featured</span>@endif</div><h3 class="mt-2 font-semibold text-slate-900">{{ $faq->question }}</h3><p class="mt-1 text-sm text-slate-500">{{ \Illuminate\Support\Str::limit($faq->answer, 120) }}</p></div>
            <div class="flex shrink-0 items-center gap-3">@can('edit faqs')<a href="{{ route('admin.faqs.edit', $faq) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">Edit</a>@endcan @can('delete faqs')<form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" onsubmit="return confirm('Delete this FAQ?')">@csrf @method('DELETE')<button class="text-sm font-semibold text-rose-600 hover:text-rose-800">Delete</button></form>@endcan</div>
        </div>
    @empty
        <div class="px-5 py-14 text-center"><p class="font-semibold text-slate-800">No FAQs found</p><p class="mt-1 text-sm text-slate-500">Try changing your filters or create a new FAQ.</p></div>
    @endforelse
    </div>
    @if ($faqs->hasPages())<div class="border-t border-slate-100 px-5 py-4">{{ $faqs->links() }}</div>@endif
</div>
@endsection