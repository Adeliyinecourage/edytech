@extends('layouts.admin', ['pageTitle' => $faq->exists ? 'Edit FAQ' : 'New FAQ'])

@section('content')
@php $input = 'mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none'; @endphp

<form method="POST" action="{{ $faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" class="max-w-3xl space-y-5 rounded-xl bg-white p-6 shadow-sm">
    @csrf
    @if ($faq->exists) @method('PUT') @endif

    <label class="block text-sm font-medium">Category *
        <select name="faq_category_id" required class="{{ $input }}">
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected((int) old('faq_category_id', $faq->faq_category_id) === $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </label>
    <label class="block text-sm font-medium">Question *
        <input name="question" value="{{ old('question', $faq->question) }}" required class="{{ $input }}">
    </label>
    <label class="block text-sm font-medium">Answer *
        <textarea name="answer" rows="6" required class="{{ $input }}">{{ old('answer', $faq->answer) }}</textarea>
    </label>
    <label class="block text-sm font-medium">Display order
        <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $faq->sort_order ?? 0) }}" class="{{ $input }} sm:w-40">
    </label>

    <div class="flex flex-wrap gap-6 text-sm">
        <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $faq->is_featured))> Featured</label>
        @can('publish faqs')
            <label class="flex items-center gap-2"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $faq->is_published))> Published</label>
        @endcan
    </div>

    <div class="flex gap-3">
        <button class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-700">Save</button>
        <a href="{{ route('admin.faqs.index') }}" class="rounded-lg border border-slate-300 px-5 py-2 text-sm">Cancel</a>
    </div>
</form>
@endsection
