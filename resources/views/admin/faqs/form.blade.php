@extends('layouts.admin', ['pageTitle' => $faq->exists ? 'Edit FAQ' : 'New FAQ'])

@section('content')
@php $input = 'mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-normal text-slate-800 outline-none focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100'; @endphp
<div class="mb-6"><a href="{{ route('admin.faqs.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">← Back to FAQs</a><h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">{{ $faq->exists ? 'Edit FAQ' : 'Create a FAQ' }}</h1><p class="mt-1 text-sm text-slate-500">Write a helpful answer to a question customers commonly ask.</p></div>
<form method="POST" action="{{ $faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" class="max-w-4xl space-y-5">
    @csrf
    @if ($faq->exists) @method('PUT') @endif
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><h2 class="font-semibold text-slate-900">Question & answer</h2><div class="mt-5 space-y-5">
        <label class="block text-sm font-semibold text-slate-700">Category *<select name="faq_category_id" required class="{{ $input }}">@foreach ($categories as $c)<option value="{{ $c->id }}" @selected((int) old('faq_category_id', $faq->faq_category_id) === $c->id)>{{ $c->name }}</option>@endforeach</select></label>
        <label class="block text-sm font-semibold text-slate-700">Question *<input name="question" value="{{ old('question', $faq->question) }}" required class="{{ $input }}" placeholder="e.g. How long does a typical repair take?"></label>
        <label class="block text-sm font-semibold text-slate-700">Answer *<textarea name="answer" rows="7" required class="{{ $input }}" placeholder="Write a clear and helpful response...">{{ old('answer', $faq->answer) }}</textarea></label>
    </div></section>
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><h2 class="font-semibold text-slate-900">Publishing options</h2><div class="mt-5 grid gap-5 sm:grid-cols-2">
        <label class="block text-sm font-semibold text-slate-700">Display order<input name="sort_order" type="number" min="0" value="{{ old('sort_order', $faq->sort_order ?? 0) }}" class="{{ $input }}"></label>
        <div class="flex flex-wrap items-center gap-5 text-sm text-slate-700 sm:pt-7"><label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $faq->is_featured)) class="rounded border-slate-300 text-blue-600"> Featured</label>@can('publish faqs')<label class="flex items-center gap-2"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $faq->is_published)) class="rounded border-slate-300 text-blue-600"> Published</label>@endcan</div>
    </div></section>
    <div class="flex flex-wrap justify-end gap-3"><a href="{{ route('admin.faqs.index') }}" class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancel</a><button class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">Save FAQ</button></div>
</form>
@endsection