@extends('layouts.public', ['pageTitle' => 'Request received', 'noindex' => true])

@section('content')
@php $waUrl = \App\Models\Setting::whatsappUrl("Hello, my repair booking reference is {$reference}."); @endphp
<div class="mx-auto max-w-xl px-4 py-16 text-center">
    <h1 class="text-3xl font-bold">Thank you, your request is in.</h1>
    <p class="mt-3 text-slate-600">Please keep your booking reference:</p>
    <p class="mt-3 inline-block rounded-lg bg-slate-100 px-6 py-3 font-mono text-2xl font-semibold tracking-wider">{{ $reference }}</p>
    <p class="mt-6 text-slate-600">Our team will review your request and contact you with the next steps.</p>

    <div class="mt-8 flex flex-wrap justify-center gap-3">
        @if ($waUrl)
            <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="rounded-full border border-green-600 px-5 py-2.5 font-medium text-green-700 hover:bg-green-50">Message us on WhatsApp</a>
        @endif
        <a href="{{ route('home') }}" class="rounded-full bg-slate-900 px-5 py-2.5 font-medium text-white">Back to home</a>
    </div>
</div>
@endsection
