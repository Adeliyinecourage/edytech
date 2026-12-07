@extends('layouts.public', [
    'pageTitle' => $service->seo_title ?: $service->title,
    'pageDescription' => $service->seo_description ?: $service->short_description,
])

@section('content')
<article class="mx-auto max-w-4xl px-4 py-12">
    <nav class="text-sm text-slate-500" aria-label="Breadcrumb">
        <a href="{{ route('services.index') }}" class="hover:underline">Services</a>
        <span class="mx-1">/</span>
        <span>{{ $service->category->name }}</span>
    </nav>

    <h1 class="mt-3 text-3xl font-bold">{{ $service->title }}</h1>
    <p class="mt-3 text-lg text-slate-600">{{ $service->short_description }}</p>

    <dl class="mt-6 grid gap-4 rounded-xl bg-slate-50 p-5 text-sm sm:grid-cols-3">
        @if ($service->estimated_duration)
            <div><dt class="font-semibold">Estimated time</dt><dd class="mt-1">{{ $service->estimated_duration }}</dd></div>
        @endif
        <div>
            <dt class="font-semibold">Price</dt>
            <dd class="mt-1">
                @if ($service->starting_price !== null)
                    From {{ number_format($service->starting_price, 2) }}
                @else
                    Quotation after diagnosis
                @endif
                @if ($service->price_note)<span class="block text-slate-500">{{ $service->price_note }}</span>@endif
            </dd>
        </div>
        @if ($service->warranty_info)
            <div><dt class="font-semibold">Warranty</dt><dd class="mt-1">{{ $service->warranty_info }}</dd></div>
        @endif
    </dl>

    @foreach ([
        'description' => 'About this service',
        'common_problems' => 'Common problems',
        'symptoms' => 'Symptoms you may notice',
        'repair_approach' => 'Our repair approach',
    ] as $field => $heading)
        @if ($service->{$field})
            <section class="mt-8">
                <h2 class="text-xl font-semibold">{{ $heading }}</h2>
                <div class="mt-2 whitespace-pre-line text-slate-700">{{ $service->{$field} }}</div>
            </section>
        @endif
    @endforeach

    <div class="mt-10">
        @if ($service->is_available)
            <a href="{{ route('booking.create', ['service' => $service->id]) }}" class="inline-block rounded-full bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700">Book this repair</a>
        @else
            <p class="rounded-lg bg-amber-50 p-4 text-sm text-amber-800">This service is not currently available. <a href="{{ route('contact.create') }}" class="underline">Contact us</a> to ask about it.</p>
        @endif
    </div>

    @if ($related->isNotEmpty())
        <section class="mt-14">
            <h2 class="text-xl font-semibold">Related services</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-3">
                @foreach ($related as $item)
                    <a href="{{ route('services.show', $item->slug) }}" class="rounded-lg border border-slate-200 p-4 text-sm font-medium hover:border-blue-400">{{ $item->title }}</a>
                @endforeach
            </div>
        </section>
    @endif
</article>
@endsection
