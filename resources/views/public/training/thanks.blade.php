@extends('layouts.public', ['pageTitle' => 'Application received | EdyTech', 'noindex' => true])

@section('content')
<section class="mx-auto max-w-2xl px-5 py-24 text-center">
    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600"><svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 12 4 4L19 6"/></svg></div>
    <p class="mt-7 text-xs font-bold uppercase tracking-[.18em] text-emerald-700">Application submitted</p>
    <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-950">Thank you for your interest.</h1>
    <p class="mt-4 leading-7 text-slate-600">Your microsoldering training application has been received. The EdyTech team will review your details and contact you about the next steps.</p>
    <p class="mt-6 rounded-xl bg-slate-50 px-4 py-3 font-mono text-sm text-slate-700">Reference: {{ $reference }}</p>
    <a href="{{ route('home') }}" class="mt-8 inline-flex rounded-full bg-blue-600 px-6 py-3 text-sm font-bold text-white hover:bg-blue-700">Back to website</a>
</section>
@endsection
