@extends('layouts.public')

@push('structured-data')
    @include('partials.json-ld', ['data' => \App\Support\StructuredData::organization()])
@endpush

@section('content')
@php use App\Models\Setting; @endphp

{{-- Hero --}}
<section class="relative isolate overflow-hidden bg-slate-950 text-white">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_78%_20%,rgba(37,99,235,.32),transparent_38%),linear-gradient(115deg,#071426_0%,#102b50_58%,#123d70_100%)]"></div>
    <div class="pointer-events-none absolute inset-0 opacity-[0.08]" style="background-image:linear-gradient(rgba(255,255,255,.18) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.18) 1px,transparent 1px);background-size:48px 48px"></div>
    <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-5 py-16 sm:py-20 lg:grid-cols-[1fr_.95fr] lg:px-8 lg:py-24">
        <div>
            <div class="inline-flex items-center gap-2 rounded-full border border-blue-200/25 bg-white/10 px-4 py-2 text-[11px] font-bold uppercase tracking-[.18em] text-blue-100">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                Smartphone repair · Board-level expertise
            </div>
            <h1 class="mt-6 max-w-2xl text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl lg:text-[3.65rem]">
                {{ Setting::get('hero_heading') ?: 'Precision phone repairs. Advanced motherboard solutions.' }}
            </h1>
            <p class="mt-6 max-w-xl text-base leading-8 text-slate-300 sm:text-lg">
                {{ Setting::get('hero_description') ?: 'From everyday smartphone faults to complex motherboard-level issues, EdyTech combines careful diagnostics, skilled repair work and practical technical training.' }}
            </p>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ route('booking.create') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-blue-500 px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-950/30 transition hover:-translate-y-0.5 hover:bg-blue-400">
                    {{ Setting::get('hero_primary_cta_text', 'Book a Repair') }}
                    <span aria-hidden="true">→</span>
                </a>
                <a href="{{ route('services.index') }}" class="inline-flex items-center justify-center rounded-full border border-white/30 px-7 py-3.5 text-sm font-semibold text-white transition hover:border-white hover:bg-white/10">
                    {{ Setting::get('hero_secondary_cta_text', 'Explore Our Services') }}
                </a>
            </div>
            <div class="mt-9 flex flex-wrap gap-x-6 gap-y-3 text-sm text-slate-300">
                <span class="inline-flex items-center gap-2"><span class="text-emerald-400">✓</span> Careful diagnostics</span>
                <span class="inline-flex items-center gap-2"><span class="text-emerald-400">✓</span> Board-level repair</span>
                <span class="inline-flex items-center gap-2"><span class="text-emerald-400">✓</span> Practical training</span>
            </div>
        </div>

        <div class="relative mx-auto w-full max-w-xl">
            <div class="absolute -inset-5 rounded-[2rem] bg-blue-400/20 blur-3xl"></div>
            <div class="relative overflow-hidden rounded-[1.75rem] border border-white/15 bg-white/10 p-2 shadow-2xl shadow-slate-950/40">
                @if (Setting::get('homepage_hero_image'))
                    <img src="{{ asset('storage/'.Setting::get('homepage_hero_image')) }}" alt="EdyTech smartphone repair and microsoldering" class="h-[300px] w-full rounded-[1.25rem] object-cover sm:h-[390px]">
                @else
                    <div class="flex h-[300px] flex-col justify-between rounded-[1.25rem] bg-[radial-gradient(circle_at_70%_30%,rgba(96,165,250,.35),transparent_35%),linear-gradient(145deg,#132d4d,#071426)] p-7 sm:h-[390px] sm:p-9">
                        <div class="flex items-center justify-between">
                            <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[11px] font-semibold uppercase tracking-wider text-blue-100">EdyTech workshop</span>
                            <span class="text-xs text-blue-100/70">Repair · Learn · Improve</span>
                        </div>
                        <div>
                            <div class="mb-5 flex h-20 w-20 items-center justify-center rounded-3xl border border-blue-200/20 bg-blue-400/15 text-4xl">⌁</div>
                            <p class="text-2xl font-bold tracking-tight sm:text-3xl">Precision at board level.</p>
                            <p class="mt-2 max-w-sm text-sm leading-6 text-slate-300">Upload a real workshop or microsoldering photo in Website Settings to personalise this space.</p>
                        </div>
                    </div>
                @endif
            </div>
            <div class="absolute -bottom-5 left-5 right-5 rounded-2xl border border-white/15 bg-slate-900/90 p-4 shadow-xl backdrop-blur sm:left-10 sm:right-10">
                <div class="flex items-center justify-between gap-4">
                    <div><p class="text-sm font-bold text-white">Advanced repair. Practical knowledge.</p><p class="mt-1 text-xs text-slate-400">Smartphone diagnostics and microsoldering</p></div>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-500 text-xl">✦</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Trust strip --}}
<section class="border-b border-slate-100 bg-white">
    <div class="mx-auto grid max-w-7xl gap-5 px-5 py-8 sm:grid-cols-3 lg:px-8">
        <div class="flex items-center gap-3"><span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-lg text-blue-700">⌕</span><div><p class="text-sm font-bold text-slate-900">Thoughtful diagnostics</p><p class="mt-1 text-xs text-slate-500">Understand the fault before repair</p></div></div>
        <div class="flex items-center gap-3"><span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-lg text-blue-700">⌘</span><div><p class="text-sm font-bold text-slate-900">Board-level capability</p><p class="mt-1 text-xs text-slate-500">Specialist smartphone repair solutions</p></div></div>
        <div class="flex items-center gap-3"><span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-lg text-blue-700">▤</span><div><p class="text-sm font-bold text-slate-900">Hands-on learning</p><p class="mt-1 text-xs text-slate-500">Face-to-face microsoldering training</p></div></div>
    </div>
</section>

{{-- Featured services --}}
@if ($featuredServices->isNotEmpty())
<section class="bg-slate-50 py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div class="max-w-2xl"><p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">Repair services</p><h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">Specialist care for your smartphone.</h2><p class="mt-4 text-base leading-7 text-slate-600">From common phone issues to complex motherboard faults, explore the services available at EdyTech.</p></div>
            <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-blue-700 hover:text-blue-900">View all services <span aria-hidden="true">→</span></a>
        </div>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($featuredServices as $service)
                <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:border-blue-200 hover:shadow-xl hover:shadow-slate-200/70">
                    @if ($service->main_image)
                        <a href="{{ route('services.show', $service->slug) }}" class="block overflow-hidden bg-slate-100">
                            <img src="{{ asset('storage/'.$service->main_image) }}" alt="{{ $service->title }}" loading="lazy" class="h-48 w-full object-cover transition duration-500 group-hover:scale-105">
                        </a>
                    @else
                        <div class="flex h-40 items-center justify-center bg-[radial-gradient(circle_at_70%_30%,rgba(96,165,250,.22),transparent_35%),linear-gradient(135deg,#eaf2ff,#dbeafe)]">
                            <span class="flex h-16 w-16 items-center justify-center rounded-2xl border border-blue-200 bg-white/80 text-3xl text-blue-700">⌘</span>
                        </div>
                    @endif
                    <div class="flex flex-1 flex-col p-6">
                        <div class="flex items-center justify-between gap-3"><span class="rounded-full bg-blue-50 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wide text-blue-700">{{ $service->category->name }}</span><span class="text-xs font-medium text-slate-400">EdyTech</span></div>
                        <h3 class="mt-4 text-lg font-bold text-slate-950">{{ $service->title }}</h3>
                        <p class="mt-2 flex-1 text-sm leading-6 text-slate-600">{{ $service->short_description }}</p>
                        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                            <a href="{{ route('services.show', $service->slug) }}" class="text-sm font-bold text-blue-700 hover:text-blue-900">Learn more <span aria-hidden="true">→</span></a>
                            <a href="{{ route('booking.create', ['service' => $service->id]) }}" class="text-sm font-semibold text-slate-600 hover:text-blue-700">Book service</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Microsoldering training promotion --}}
<section class="bg-white py-20 sm:py-24">
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-5 lg:grid-cols-2 lg:gap-16 lg:px-8">
        <div class="relative">
            @if (Setting::get('training_image'))
                <img src="{{ asset('storage/'.Setting::get('training_image')) }}" alt="Practical microsoldering training at EdyTech" loading="lazy" class="h-[300px] w-full rounded-[1.75rem] object-cover shadow-xl sm:h-[410px]">
            @elseif (Setting::get('workshop_image'))
                <img src="{{ asset('storage/'.Setting::get('workshop_image')) }}" alt="EdyTech repair workshop" loading="lazy" class="h-[300px] w-full rounded-[1.75rem] object-cover shadow-xl sm:h-[410px]">
            @else
                <div class="flex h-[300px] items-end rounded-[1.75rem] bg-[radial-gradient(circle_at_70%_25%,rgba(96,165,250,.35),transparent_32%),linear-gradient(145deg,#102b50,#071426)] p-8 shadow-xl sm:h-[410px] sm:p-10">
                    <div><span class="rounded-full border border-white/20 bg-white/10 px-3 py-2 text-xs font-semibold text-blue-100">EdyTech Training</span><p class="mt-5 max-w-sm text-3xl font-extrabold text-white sm:text-4xl">Learn the craft. Build practical skills.</p><p class="mt-3 max-w-sm text-sm leading-6 text-slate-300">A dedicated training photo can be uploaded in Website Settings.</p></div>
                </div>
            @endif
        </div>
        <div>
            <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">Learn with EdyTech</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">Take your repair skills further with microsoldering training.</h2>
            <p class="mt-5 text-base leading-8 text-slate-600">Build practical knowledge through a three-month, face-to-face microsoldering programme. Training takes place with the tools and equipment provided by EdyTech, so you do not need to bring your own setup.</p>
            <ul class="mt-6 space-y-3 text-sm font-medium text-slate-700">
                <li class="flex items-start gap-3"><span class="mt-0.5 text-emerald-600">✓</span><span>Three months of face-to-face training</span></li>
                <li class="flex items-start gap-3"><span class="mt-0.5 text-emerald-600">✓</span><span>Tools and equipment provided during training</span></li>
                <li class="flex items-start gap-3"><span class="mt-0.5 text-emerald-600">✓</span><span>Practical learning in a repair-focused environment</span></li>
            </ul>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('training.apply') }}" class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700">Apply for Training <span aria-hidden="true">→</span></a>
                <a href="{{ route('faqs.index') }}" class="inline-flex items-center rounded-full border border-slate-300 px-7 py-3.5 text-sm font-semibold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">Read FAQs</a>
            </div>
        </div>
    </div>
</section>

{{-- Testimonials --}}
@if ($testimonials->isNotEmpty())
<section class="bg-slate-50 py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="mx-auto max-w-2xl text-center"><p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">Customer feedback</p><h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">Good work speaks for itself.</h2><p class="mt-4 text-slate-600">A few words from customers who have experienced our service.</p></div>
        <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($testimonials as $t)
                <figure class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-lg tracking-[.12em] text-amber-500" aria-label="{{ $t->rating }} out of 5">{{ str_repeat('★', $t->rating) }}{{ str_repeat('☆', 5 - $t->rating) }}</p>
                    <blockquote class="mt-4 text-sm leading-7 text-slate-700">“{{ $t->feedback }}”</blockquote>
                    <figcaption class="mt-6 border-t border-slate-100 pt-4 text-sm font-bold text-slate-900">{{ $t->display_name }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- FAQs --}}
@if ($faqs->isNotEmpty())
<section class="bg-white py-20 sm:py-24" x-data="{ open: null }">
    <div class="mx-auto grid max-w-7xl gap-10 px-5 lg:grid-cols-[.8fr_1.2fr] lg:px-8">
        <div><p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">Need to know</p><h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">Questions? We've got answers.</h2><p class="mt-4 max-w-md leading-7 text-slate-600">Find quick answers about smartphone repairs, our process and microsoldering training.</p><a href="{{ route('faqs.index') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-blue-700 hover:text-blue-900">Visit our help centre <span aria-hidden="true">→</span></a></div>
        <div class="divide-y divide-slate-200 rounded-2xl border border-slate-200 bg-slate-50">
            @foreach ($faqs as $faq)
                <div class="p-5 sm:p-6">
                    <button type="button" class="flex w-full items-center justify-between gap-5 text-left text-sm font-semibold text-slate-900" @click="open = open === {{ $faq->id }} ? null : {{ $faq->id }}" :aria-expanded="open === {{ $faq->id }}">
                        <span>{{ $faq->question }}</span><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-white text-lg text-slate-600" x-text="open === {{ $faq->id }} ? '−' : '+'"></span>
                    </button>
                    <div x-show="open === {{ $faq->id }}" x-cloak x-collapse><p class="mt-4 whitespace-pre-line pr-8 text-sm leading-7 text-slate-600">{{ $faq->answer }}</p></div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Final CTA --}}
<section class="bg-white px-5 pb-20">
    <div class="relative mx-auto max-w-7xl overflow-hidden rounded-[2rem] bg-[radial-gradient(circle_at_90%_10%,rgba(96,165,250,.35),transparent_32%),linear-gradient(115deg,#0b1c33,#174b83)] px-6 py-14 text-center text-white sm:px-12 sm:py-16">
        <div class="relative mx-auto max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-200">Let's get it working</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Need a repair or ready to learn?</h2>
            <p class="mt-4 leading-7 text-blue-100/85">Talk to EdyTech about your smartphone repair or take the next step towards practical microsoldering training.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('booking.create') }}" class="inline-flex items-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-bold text-slate-900 transition hover:bg-blue-50">Book a Repair <span aria-hidden="true">→</span></a>
                <a href="{{ route('training.apply') }}" class="inline-flex items-center gap-2 rounded-full border border-white/40 px-7 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">Apply for Training</a>
            </div>
        </div>
    </div>
</section>
@endsection
