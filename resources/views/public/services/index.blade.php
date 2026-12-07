@extends('layouts.public', ['pageTitle' => 'Our Services', 'pageDescription' => 'Browse our repair, diagnostics and microsoldering services.'])

@section('content')
<div class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
    <div class="max-w-2xl">
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-blue-600">What we do</p>
        <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Our Services</h1>
        <p class="mt-3 text-slate-600">Specialist phone repair, board-level diagnostics and microsoldering solutions.</p>
    </div>

    @forelse ($categories as $category)
        <section class="mt-12">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900">{{ $category->name }}</h2>
                    @if ($category->description)
                        <p class="mt-1 text-sm text-slate-600">{{ $category->description }}</p>
                    @endif
                </div>
            </div>
            <div class="mt-5 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($category->services as $service)
                    <a href="{{ route('services.show', $service->slug) }}" class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-blue-200 hover:shadow-lg">
                        @if ($service->main_image)
                            <div class="aspect-[16/10] overflow-hidden bg-slate-100">
                                <img src="{{ asset('storage/'.$service->main_image) }}" alt="{{ $service->title }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            </div>
                        @else
                            <div class="flex aspect-[16/10] items-center justify-center bg-gradient-to-br from-slate-100 to-blue-50">
                                <svg viewBox="0 0 64 64" class="h-12 w-12 text-blue-300" fill="none" aria-hidden="true"><rect x="12" y="12" width="40" height="40" rx="8" stroke="currentColor" stroke-width="2"/><path d="M22 32h20M32 22v20M22 22l20 20M42 22L22 42" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                            </div>
                        @endif
                        <div class="p-5">
                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-700">{{ $service->title }}</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">{{ $service->short_description }}</p>
                            <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-blue-600">Explore service <span aria-hidden="true">→</span></span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @empty
        <p class="mt-8 rounded-xl border border-slate-200 bg-slate-50 p-6 text-slate-600">Our services will be listed here soon.</p>
    @endforelse
</div>
@endsection
