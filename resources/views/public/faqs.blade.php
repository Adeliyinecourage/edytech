@extends('layouts.public', ['pageTitle' => 'Frequently Asked Questions'])

@push('structured-data')
    @if ($faqSchema = \App\Support\StructuredData::faqPage($categories->flatMap->faqs))
        @include('partials.json-ld', ['data' => $faqSchema])
    @endif
@endpush

@section('content')
<div class="mx-auto max-w-3xl px-4 py-12" x-data="{ open: null, q: '' }">
    <h1 class="text-3xl font-bold">Frequently Asked Questions</h1>

    <label class="mt-6 block">
        <span class="sr-only">Search questions</span>
        <input type="search" x-model="q" placeholder="Search questions…" class="w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none">
    </label>

    @forelse ($categories as $category)
        <section class="mt-8">
            <h2 class="text-lg font-semibold">{{ $category->name }}</h2>
            <div class="mt-3 divide-y divide-slate-200 rounded-xl border border-slate-200">
                @foreach ($category->faqs as $faq)
                    <div class="p-4" x-show="!q || {{ Js::from(mb_strtolower($faq->question.' '.$faq->answer)) }}.includes(q.toLowerCase())">
                        <button type="button" class="flex w-full items-center justify-between text-left font-medium" @click="open = open === {{ $faq->id }} ? null : {{ $faq->id }}" :aria-expanded="open === {{ $faq->id }}">
                            {{ $faq->question }}
                            <span x-text="open === {{ $faq->id }} ? '−' : '+'" class="ml-4 text-slate-400"></span>
                        </button>
                        <p x-show="open === {{ $faq->id }}" x-cloak class="mt-2 whitespace-pre-line text-sm text-slate-600">{{ $faq->answer }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @empty
        <p class="mt-8 text-slate-600">No questions have been published yet.</p>
    @endforelse

    <p class="mt-10 text-sm text-slate-600">Can't find your answer? <a href="{{ route('contact.create') }}" class="font-medium text-blue-600 hover:underline">Contact us</a>.</p>
</div>
@endsection
