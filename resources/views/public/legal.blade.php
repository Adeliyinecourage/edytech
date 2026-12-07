@extends('layouts.public', ['pageTitle' => $page['title'].' | '.\\App\\Models\\Setting::get('company_name', 'EdyTech')])

@section('content')
<section class="bg-slate-950 px-5 py-16 text-white md:py-20">
    <div class="mx-auto max-w-4xl">
        <p class="text-xs font-bold uppercase tracking-[.22em] text-blue-300">EdyTech · Legal information</p>
        <h1 class="mt-3 text-3xl font-extrabold tracking-tight md:text-5xl">{{ $page['title'] }}</h1>
        <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-300">Please read this information carefully. Contact our team if you have questions.</p>
    </div>
</section>
<section class="px-5 py-12 md:py-16">
    <article class="mx-auto max-w-4xl rounded-3xl border border-slate-200 bg-white p-6 shadow-sm md:p-10">
        <div class="whitespace-pre-line break-words text-sm leading-8 text-slate-700 md:text-base">{{ $content }}</div>
    </article>
</section>
@endsection
