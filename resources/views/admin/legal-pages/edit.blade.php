@extends('layouts.admin', ['pageTitle' => 'Edit '.$page['title']])

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.legal-pages.index') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-800">← Legal & Privacy</a>
    <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">Edit {{ $page['title'] }}</h1>
    <p class="mt-1 text-sm text-slate-500">Formatting uses Markdown: <code>## Heading</code>, <code>- list item</code>, <code>**bold**</code>. Placeholders <code>@{{company}}</code>, <code>@{{contact_details}}</code> and <code>@{{updated}}</code> are filled in automatically.</p>
</div>
<form method="POST" action="{{ route('admin.legal-pages.update', $slug) }}" class="space-y-5">
    @csrf
    @method('PUT')
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <label for="content" class="block text-sm font-semibold text-slate-700">Page content</label>
        <textarea id="content" name="content" rows="26" required class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 font-mono text-sm leading-6 text-slate-800 outline-none focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100">{{ old('content', $content) }}</textarea>
        @error('content')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        <p class="mt-2 text-xs text-slate-500">Maximum 50,000 characters. HTML and scripts are not executed.</p>
    </section>
    <div class="flex justify-end gap-3">
        <a href="{{ route('admin.legal-pages.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600">Cancel</a>
        <button class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Save page</button>
    </div>
</form>
@endsection
