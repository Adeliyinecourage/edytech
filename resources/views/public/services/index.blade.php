@extends('layouts.public', ['pageTitle' => 'Our Services', 'pageDescription' => 'Browse our repair, diagnostics and microsoldering services.'])

@section('content')
<div class="mx-auto max-w-6xl px-4 py-12">
    <h1 class="text-3xl font-bold">Our Services</h1>

    @forelse ($categories as $category)
        <section class="mt-10">
            <h2 class="text-xl font-semibold">{{ $category->name }}</h2>
            @if ($category->description)
                <p class="mt-1 text-sm text-slate-600">{{ $category->description }}</p>
            @endif
            <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($category->services as $service)
                    <a href="{{ route('services.show', $service->slug) }}" class="block rounded-xl border border-slate-200 p-5 shadow-sm transition hover:border-blue-400">
                        <h3 class="font-semibold">{{ $service->title }}</h3>
                        <p class="mt-2 text-sm text-slate-600">{{ $service->short_description }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    @empty
        <p class="mt-8 text-slate-600">Our services will be listed here soon.</p>
    @endforelse
</div>
@endsection
