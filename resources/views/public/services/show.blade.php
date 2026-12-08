@extends('layouts.public', [
    'pageTitle' => $service->seo_title ?: $service->title,
    'pageDescription' => $service->seo_description ?: $service->short_description,
])

@push('structured-data')
    @include('partials.json-ld', ['data' => \App\Support\StructuredData::service($service)])
    @include('partials.json-ld', ['data' => \App\Support\StructuredData::breadcrumbs([
        ['Home', route('home')],
        ['Services', route('services.index')],
        [$service->title, route('services.show', $service->slug)],
    ])])
@endpush

@section('content')
<article class="mx-auto max-w-5xl px-4 py-12">
    <nav class="text-sm text-slate-500" aria-label="Breadcrumb">
        <a href="{{ route('services.index') }}" class="hover:underline">Services</a>
        <span class="mx-1">/</span>
        <span>{{ $service->category->name }}</span>
    </nav>

    <div class="mt-5 grid items-start gap-8 lg:grid-cols-2">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">{{ $service->title }}</h1>
            <p class="mt-4 text-lg leading-7 text-slate-600">{{ $service->short_description }}</p>
            <dl class="mt-7 grid gap-4 rounded-2xl bg-slate-50 p-5 text-sm sm:grid-cols-2">
                @if ($service->estimated_duration)
                    <div><dt class="font-semibold text-slate-900">{{ $service->slug === 'practical-microsoldering-training' ? 'Programme duration' : 'Estimated time' }}</dt><dd class="mt-1 text-slate-600">{{ $service->estimated_duration }}</dd></div>
                @endif
                <div>
                    <dt class="font-semibold text-slate-900">{{ $service->slug === 'practical-microsoldering-training' ? 'Programme fees' : 'Price' }}</dt>
                    <dd class="mt-1 text-slate-600">
                        @if ($service->slug === 'practical-microsoldering-training')
                            Training programme
                        @elseif ($service->starting_price !== null)
                            From {{ number_format($service->starting_price, 2) }}
                        @else
                            Quotation after assessment
                        @endif
                        @if ($service->price_note)<span class="block text-slate-500">{{ $service->price_note }}</span>@endif
                    </dd>
                </div>
                @if ($service->warranty_info)
                    <div><dt class="font-semibold text-slate-900">Warranty</dt><dd class="mt-1 text-slate-600">{{ $service->warranty_info }}</dd></div>
                @endif
            </dl>
        </div>
        @if ($service->main_image)
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-100 shadow-sm">
                <img src="{{ asset('storage/'.$service->main_image) }}" alt="{{ $service->title }}" class="aspect-[4/3] w-full object-cover">
            </div>
        @endif
    </div>

    @foreach ([
        'description' => 'About this service',
        'common_problems' => 'Common problems',
        'symptoms' => 'Symptoms you may notice',
        'repair_approach' => 'Our repair approach',
    ] as $field => $heading)
        @if ($service->{$field})
            <section class="mt-10 max-w-3xl">
                <h2 class="text-xl font-semibold text-slate-900">{{ $heading }}</h2>
                <div class="mt-2 whitespace-pre-line leading-7 text-slate-700">{{ $service->{$field} }}</div>
            </section>
        @endif
    @endforeach

    <div class="mt-10">
        @if ($service->slug === 'practical-microsoldering-training')
            <a href="{{ route('training.apply') }}" class="inline-block rounded-full bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700">Apply for Training</a>
        @elseif ($service->is_available)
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
                    <a href="{{ route('services.show', $item->slug) }}" class="overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:border-blue-300">
                        @if ($item->main_image)<img src="{{ asset('storage/'.$item->main_image) }}" alt="{{ $item->title }}" loading="lazy" class="aspect-[16/9] w-full object-cover">@endif
                        <span class="block p-4 text-sm font-semibold text-slate-800">{{ $item->title }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</article>
@endsection
