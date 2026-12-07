@extends('layouts.public')

@section('content')
@php use App\Models\Setting; @endphp

{{-- Homepage hero --}}
<section class="relative isolate overflow-hidden text-white" style="background: radial-gradient(ellipse at 78% 28%, rgba(37,99,235,.42), transparent 38%), linear-gradient(120deg, #071426 0%, #102b50 58%, #123d70 100%);">
    <div class="pointer-events-none absolute inset-0 opacity-[0.12]" style="background-image: linear-gradient(rgba(255,255,255,.18) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.18) 1px, transparent 1px); background-size: 48px 48px;"></div>
    <div class="relative mx-auto grid max-w-6xl items-center gap-12 px-4 py-20 sm:py-24 lg:grid-cols-[1.08fr_.92fr] lg:py-28">
        <div>
            <div class="inline-flex items-center gap-2 rounded-full border border-blue-200/25 bg-white/10 px-4 py-2 text-xs font-semibold tracking-[.16em] text-blue-100 uppercase">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                Phone repair & microsoldering
            </div>
            <h1 class="mt-6 max-w-2xl text-4xl font-bold leading-[1.12] tracking-tight sm:text-5xl lg:text-6xl">
                {{ Setting::get('hero_heading') ?: 'Expert repairs. Reliable results.' }}
            </h1>
            <p class="mt-6 max-w-xl text-base leading-7 text-slate-200 sm:text-lg">
                {{ Setting::get('hero_description') ?: 'From everyday device issues to complex motherboard repairs, our technicians help get your technology working at its best.' }}
            </p>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ route('booking.create') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-blue-500 px-7 py-3.5 text-sm font-semibold text-white shadow-lg shadow-blue-950/30 transition hover:bg-blue-400">
                    {{ Setting::get('hero_primary_cta_text', 'Book a Repair') }}
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('services.index') }}" class="inline-flex items-center justify-center rounded-full border border-white/30 px-7 py-3.5 text-sm font-semibold text-white transition hover:border-white hover:bg-white/10">
                    {{ Setting::get('hero_secondary_cta_text', 'Explore Our Services') }}
                </a>
            </div>
            <div class="mt-10 flex flex-wrap items-center gap-x-7 gap-y-3 text-sm text-slate-300">
                <span class="inline-flex items-center gap-2"><svg class="h-4 w-4 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 12 4 4L19 6"/></svg> Skilled technicians</span>
                <span class="inline-flex items-center gap-2"><svg class="h-4 w-4 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 12 4 4L19 6"/></svg> Clear communication</span>
                <span class="inline-flex items-center gap-2"><svg class="h-4 w-4 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 12 4 4L19 6"/></svg> Quality-focused service</span>
            </div>
        </div>

        <div class="relative mx-auto w-full max-w-lg">
            <div class="absolute -inset-5 rounded-[2rem] bg-blue-400/15 blur-2xl"></div>
            <div class="relative rounded-[1.75rem] border border-white/15 bg-white/[0.08] p-5 shadow-2xl shadow-slate-950/30 backdrop-blur-sm sm:p-7">
                <div class="flex items-center justify-between border-b border-white/10 pb-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-500 text-white">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="6" y="2.5" width="12" height="19" rx="2.2"/><path d="M10 18.5h4"/></svg>
                        </div>
                        <div><p class="text-sm font-semibold text-white">Device care, done right</p><p class="mt-0.5 text-xs text-blue-100/70">Repair support you can count on</p></div>
                    </div>
                    <span class="rounded-full bg-emerald-400/15 px-3 py-1 text-[11px] font-semibold text-emerald-300">Here to help</span>
                </div>
                <div class="grid grid-cols-2 gap-3 py-5">
                    <div class="rounded-2xl bg-slate-950/25 p-4">
                        <svg class="h-7 w-7 text-blue-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M9 3h6m-3 0v5m-4 0h8l2 3-2 3H8l-2-3 2-3Z"/><path d="M12 14v3m-4 4h8m-7-4h6l1 4H8l1-4Z"/></svg>
                        <p class="mt-5 text-sm font-semibold text-white">Microsoldering training</p><p class="mt-1 text-xs leading-5 text-slate-300">Practical, hands-on technical training</p>
                    </div>
                    <div class="rounded-2xl bg-slate-950/25 p-4">
                        <svg class="h-7 w-7 text-blue-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M10 18.5h4"/></svg>
                        <p class="mt-5 text-sm font-semibold text-white">Phone repairs</p><p class="mt-1 text-xs leading-5 text-slate-300">Diagnosis and device restoration</p>
                    </div>
                    <div class="rounded-2xl bg-slate-950/25 p-4">
                        <svg class="h-7 w-7 text-blue-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M9 1v3m6-3v3M9 20v3m6-3v3M1 9h3m-3 6h3m16-6h3m-3 6h3M9 9h6v6H9z"/></svg>
                        <p class="mt-5 text-sm font-semibold text-white">Board-level work</p><p class="mt-1 text-xs leading-5 text-slate-300">Advanced diagnostics and repair</p>
                    </div>
                    <div class="rounded-2xl bg-slate-950/25 p-4">
                        <svg class="h-7 w-7 text-blue-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M7 8h3v3H7zm7 5h3v3h-3zM10 9h4m-2 0v4m-2 3h2"/></svg>
                        <p class="mt-5 text-sm font-semibold text-white">Microsoldering</p><p class="mt-1 text-xs leading-5 text-slate-300">Precision motherboard-level repair</p>
                    </div>
                </div>
                <div class="flex items-center justify-between rounded-xl border border-white/10 bg-white/[0.06] px-4 py-3">
                    <p class="text-xs text-slate-200">Not sure what's wrong with your device?</p>
                    <a href="{{ route('booking.create') }}" class="text-xs font-semibold text-blue-200 hover:text-white">Let's diagnose <span aria-hidden="true">→</span></a>
                </div>
            </div>
            <div class="absolute -right-3 -top-5 hidden rounded-xl border border-white/15 bg-white px-4 py-3 text-slate-900 shadow-xl sm:block">
                <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Your device</p>
                <p class="mt-1 text-sm font-bold">In capable hands.</p>
            </div>
        </div>
    </div>
</section>

{{-- Trust highlights --}}
<section class="border-b border-slate-100 bg-white">
    <div class="mx-auto grid max-w-6xl gap-5 px-4 py-7 sm:grid-cols-3">
        <div class="flex items-center gap-3"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 8h8v8H8zM2 9h2m-2 6h2m16-6h2m-2 6h2M9 2v2m6-2v2m-6 16v2m6-2v2"/></svg></span><div><p class="text-sm font-semibold text-slate-900">Careful diagnostics</p><p class="text-xs text-slate-500">Understand the issue before repair</p></div></div>
        <div class="flex items-center gap-3"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 18 18 4m-9 0h9v9"/><path d="M5 5h4M5 5v4m14 10h-4m4 0v-4"/></svg></span><div><p class="text-sm font-semibold text-slate-900">A range of solutions</p><p class="text-xs text-slate-500">Support across devices and technology</p></div></div>
        <div class="flex items-center gap-3"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 12a9 9 0 0 1 18 0v5a2 2 0 0 1-2 2h-2v-7h4M3 12v5a2 2 0 0 0 2 2h2v-7H3Z"/><path d="M12 21h3"/></svg></span><div><p class="text-sm font-semibold text-slate-900">Helpful communication</p><p class="text-xs text-slate-500">Know what's happening with your repair</p></div></div>
    </div>
</section>


{{-- Featured services --}}
@if ($featuredServices->isNotEmpty())
<section class="bg-slate-50 py-20 sm:py-24">
    <div class="mx-auto max-w-6xl px-4">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div class="max-w-2xl"><p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">What we do</p><h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Technical expertise for the devices you depend on.</h2><p class="mt-4 text-base leading-7 text-slate-600">Explore our featured services and find the right support for your device.</p></div>
            <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-700 hover:text-blue-900">View all services <span aria-hidden="true">→</span></a>
        </div>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($featuredServices as $service)
                <article class="group flex flex-col rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-blue-200 hover:shadow-xl hover:shadow-slate-200/60">
                    <div class="flex items-center justify-between gap-3">
                        <span class="rounded-full bg-blue-50 px-3 py-1.5 text-[11px] font-bold uppercase tracking-wide text-blue-700">{{ $service->category->name }}</span>
                        <svg class="h-5 w-5 text-slate-300 transition group-hover:translate-x-1 group-hover:text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                    </div>
                    <h3 class="mt-5 text-lg font-bold text-slate-900">{{ $service->title }}</h3>
                    <p class="mt-2 flex-1 text-sm leading-6 text-slate-600">{{ $service->short_description }}</p>
                    @if ($service->starting_price !== null)
                        <p class="mt-5 border-t border-slate-100 pt-4 text-sm font-semibold text-slate-900">From {{ number_format($service->starting_price, 2) }}</p>
                    @else
                        <div class="mt-5 border-t border-slate-100 pt-4"></div>
                    @endif
                    <div class="mt-4 flex items-center gap-5 text-sm font-semibold">
                        <a href="{{ route('services.show', $service->slug) }}" class="text-blue-700 hover:text-blue-900">Learn more</a>
                        <a href="{{ route('booking.create', ['service' => $service->id]) }}" class="text-slate-700 hover:text-blue-700">Book now</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Testimonials --}}
@if ($testimonials->isNotEmpty())
<section class="bg-white py-20 sm:py-24">
    <div class="mx-auto max-w-6xl px-4">
        <div class="mx-auto max-w-2xl text-center"><p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">Customer feedback</p><h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Good work speaks for itself.</h2><p class="mt-4 text-slate-600">A few words from customers who have experienced our service.</p></div>
        <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($testimonials as $t)
                <figure class="rounded-2xl border border-slate-200 bg-slate-50/70 p-6">
                    <p class="text-lg tracking-[.12em] text-amber-500" aria-label="{{ $t->rating }} out of 5">{{ str_repeat('★', $t->rating) }}{{ str_repeat('☆', 5 - $t->rating) }}</p>
                    <blockquote class="mt-4 text-sm leading-7 text-slate-700">“{{ $t->feedback }}”</blockquote>
                    <figcaption class="mt-6 border-t border-slate-200 pt-4 text-sm font-bold text-slate-900">{{ $t->display_name }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Frequently asked questions --}}
@if ($faqs->isNotEmpty())
<section class="bg-slate-50 py-20 sm:py-24" x-data="{ open: null }">
    <div class="mx-auto grid max-w-6xl gap-10 px-4 lg:grid-cols-[.8fr_1.2fr]">
        <div><p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">Need to know</p><h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Questions? We've got answers.</h2><p class="mt-4 max-w-md leading-7 text-slate-600">Find quick answers to common questions about our services and repair process.</p><a href="{{ route('faqs.index') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-blue-700 hover:text-blue-900">Visit our help centre <span aria-hidden="true">→</span></a></div>
        <div class="divide-y divide-slate-200 rounded-2xl border border-slate-200 bg-white">
            @foreach ($faqs as $faq)
                <div class="p-5 sm:p-6">
                    <button type="button" class="flex w-full items-center justify-between gap-5 text-left text-sm font-semibold text-slate-900" @click="open = open === {{ $faq->id }} ? null : {{ $faq->id }}" :aria-expanded="open === {{ $faq->id }}">
                        <span>{{ $faq->question }}</span>
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-100 text-lg text-slate-600" x-text="open === {{ $faq->id }} ? '−' : '+'"></span>
                    </button>
                    <div x-show="open === {{ $faq->id }}" x-cloak x-collapse>
                        <p class="mt-4 whitespace-pre-line pr-8 text-sm leading-7 text-slate-600">{{ $faq->answer }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Final booking call to action --}}
<section class="bg-white px-4 py-16 sm:py-20">
    <div class="relative mx-auto max-w-6xl overflow-hidden rounded-[2rem] px-6 py-12 text-center text-white sm:px-12 sm:py-16" style="background: radial-gradient(circle at 90% 10%, rgba(96,165,250,.35), transparent 32%), linear-gradient(115deg, #0b1c33, #174b83);">
        <div class="relative mx-auto max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-200">Let's get it working</p>
            <h2 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">Your device deserves the right care.</h2>
            <p class="mt-4 leading-7 text-blue-100/85">Tell us what's going on. We'll help you take the next step.</p>
            <a href="{{ route('booking.create') }}" class="mt-8 inline-flex items-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-bold text-slate-900 transition hover:bg-blue-50">Book a Repair <span aria-hidden="true">→</span></a>
        </div>
    </div>
</section>
@endsection
