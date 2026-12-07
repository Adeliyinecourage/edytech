@extends('layouts.public')

@section('content')
@php use App\Models\Setting; @endphp

{{-- Hero: all text comes from website settings --}}
<section class="bg-gradient-to-br from-slate-900 to-blue-900 text-white">
    <div class="mx-auto max-w-6xl px-4 py-24">
        <h1 class="max-w-3xl text-4xl font-bold leading-tight md:text-5xl">{{ Setting::get('hero_heading') }}</h1>
        <p class="mt-4 max-w-2xl text-lg text-slate-200">{{ Setting::get('hero_description') }}</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('booking.create') }}" class="rounded-full bg-white px-6 py-3 font-semibold text-slate-900 hover:bg-slate-100">{{ Setting::get('hero_primary_cta_text', 'Book a Repair') }}</a>
            <a href="{{ route('services.index') }}" class="rounded-full border border-white/60 px-6 py-3 font-semibold hover:bg-white/10">{{ Setting::get('hero_secondary_cta_text', 'Explore Our Services') }}</a>
        </div>
    </div>
</section>

@if ($featuredServices->isNotEmpty())
<section class="mx-auto max-w-6xl px-4 pt-16">
    <h2 class="text-2xl font-bold">Featured services</h2>
    <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($featuredServices as $service)
            <article class="flex flex-col rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-blue-600">{{ $service->category->name }}</p>
                <h3 class="mt-1 text-lg font-semibold">{{ $service->title }}</h3>
                <p class="mt-2 flex-1 text-sm text-slate-600">{{ $service->short_description }}</p>
                @if ($service->starting_price !== null)
                    <p class="mt-3 text-sm font-medium">From {{ number_format($service->starting_price, 2) }}</p>
                @endif
                <div class="mt-4 flex items-center gap-4 text-sm font-medium">
                    <a href="{{ route('services.show', $service->slug) }}" class="text-blue-600 hover:underline">Learn more</a>
                    <a href="{{ route('booking.create', ['service' => $service->id]) }}" class="text-slate-900 hover:underline">Book now</a>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endif

@if ($testimonials->isNotEmpty())
<section class="mx-auto max-w-6xl px-4 pt-16">
    <h2 class="text-2xl font-bold">What customers say</h2>
    <div class="mt-6 grid gap-6 md:grid-cols-3">
        @foreach ($testimonials as $t)
            <figure class="rounded-xl bg-slate-50 p-5">
                <p class="text-amber-500" aria-label="{{ $t->rating }} out of 5">{{ str_repeat('★', $t->rating) }}{{ str_repeat('☆', 5 - $t->rating) }}</p>
                <blockquote class="mt-2 text-sm text-slate-700">{{ $t->feedback }}</blockquote>
                <figcaption class="mt-3 text-sm font-semibold">{{ $t->display_name }}</figcaption>
            </figure>
        @endforeach
    </div>
</section>
@endif

@if ($faqs->isNotEmpty())
<section class="mx-auto max-w-3xl px-4 pt-16" x-data="{ open: null }">
    <h2 class="text-2xl font-bold">Common questions</h2>
    <div class="mt-6 divide-y divide-slate-200 rounded-xl border border-slate-200">
        @foreach ($faqs as $faq)
            <div class="p-4">
                <button type="button" class="flex w-full items-center justify-between text-left font-medium" @click="open = open === {{ $faq->id }} ? null : {{ $faq->id }}" :aria-expanded="open === {{ $faq->id }}">
                    {{ $faq->question }}
                    <span x-text="open === {{ $faq->id }} ? '−' : '+'" class="ml-4 text-slate-400"></span>
                </button>
                <p x-show="open === {{ $faq->id }}" x-cloak class="mt-2 whitespace-pre-line text-sm text-slate-600">{{ $faq->answer }}</p>
            </div>
        @endforeach
    </div>
    <a href="{{ route('faqs.index') }}" class="mt-4 inline-block text-sm font-medium text-blue-600 hover:underline">See all FAQs</a>
</section>
@endif

<section class="mx-auto mt-16 max-w-6xl px-4">
    <div class="rounded-2xl bg-blue-600 px-6 py-10 text-center text-white">
        <h2 class="text-2xl font-bold">Need a repair?</h2>
        <p class="mt-2 text-blue-100">Send us the details and we will get back to you with the next steps.</p>
        <a href="{{ route('booking.create') }}" class="mt-6 inline-block rounded-full bg-white px-6 py-3 font-semibold text-blue-700">Book a Repair</a>
    </div>
</section>
@endsection
