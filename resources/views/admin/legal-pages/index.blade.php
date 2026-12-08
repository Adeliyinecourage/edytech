@extends('layouts.admin', ['pageTitle' => 'Legal & Privacy'])

@section('content')
<div class="mb-6">
    <p class="text-sm text-slate-500">Website content</p>
    <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Legal & Privacy</h1>
    <p class="mt-1 text-sm text-slate-500">Manage the legal information visitors can read on your website.</p>
</div>
<div class="grid gap-4 md:grid-cols-3">
    @foreach ($pages as $slug => $page)
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><path d="M14 3v6h5M9 13h6m-6 4h6"/></svg>
            </div>
            <h2 class="mt-4 font-semibold text-slate-900">{{ $page['title'] }}</h2>
            <p class="mt-1 text-xs leading-5 text-slate-500">Public page: /{{ $slug === 'privacy' ? 'privacy-policy' : ($slug === 'terms' ? 'terms-and-conditions' : 'cookie-policy') }}</p>
            @if ($page['reviewed'])
                <p class="mt-3 inline-block rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Edited by your team{{ $page['updated_at'] ? ' · '.\Illuminate\Support\Carbon::parse($page['updated_at'])->format('j M Y') : '' }}</p>
            @else
                <p class="mt-3 inline-block rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800">Starter text – needs review</p>
            @endif
            <div class="mt-5 flex items-center justify-between">
                <a href="{{ route('legal.show', $slug) }}" target="_blank" class="text-xs font-semibold text-slate-500 hover:text-blue-700">View page ↗</a>
                <a href="{{ route('admin.legal-pages.edit', $slug) }}" class="rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-700">Edit page</a>
            </div>
        </section>
    @endforeach
</div>
<div class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm leading-6 text-amber-900">
    <strong>Before publishing:</strong> These pages start with editable draft wording. Update them to reflect EdyTech's real practices, confirm the business contact details and have the final wording reviewed for applicable Ghanaian data protection and consumer requirements.
</div>
@endsection
