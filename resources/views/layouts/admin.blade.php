<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $pageTitle ?? 'Admin' }} | {{ \App\Models\Setting::get('company_name', 'EdyTech') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased" x-data="{ nav: false }">
@php
    $user = auth()->user();
    $links = [
        ['Dashboard', 'admin.dashboard', null, 'admin.dashboard'],
        ['Services', 'admin.services.index', 'view services', 'admin.services.*'],
        ['FAQs', 'admin.faqs.index', 'view faqs', 'admin.faqs.*'],
        ['Bookings & Enquiries', 'admin.bookings.index', 'view bookings', 'admin.bookings.*'],
        ['Website Settings', 'admin.settings.edit', 'manage settings', 'admin.settings.*'],
    ];
@endphp

<div class="flex min-h-screen">
    <aside class="fixed inset-y-0 left-0 z-30 w-60 -translate-x-full bg-slate-900 text-slate-200 transition md:static md:translate-x-0"
           :class="{ 'translate-x-0': nav }">
        <div class="px-5 py-5 text-lg font-bold text-white">{{ \App\Models\Setting::get('company_name', 'EdyTech') }} Admin</div>
        <nav class="space-y-1 px-3 text-sm" aria-label="Admin">
            @foreach ($links as [$label, $route, $permission, $pattern])
                @if (! $permission || $user->can($permission))
                    <a href="{{ route($route) }}"
                       class="block rounded-lg px-3 py-2 {{ request()->routeIs($pattern) ? 'bg-slate-700 text-white' : 'hover:bg-slate-800' }}">{{ $label }}</a>
                @endif
            @endforeach
        </nav>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3">
            <button type="button" class="rounded p-2 md:hidden" @click="nav = !nav" aria-label="Toggle menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <h1 class="text-lg font-semibold">{{ $pageTitle ?? 'Admin' }}</h1>
            <div class="flex items-center gap-3 text-sm">
                <span class="hidden text-slate-600 sm:inline">{{ $user->name }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="rounded-lg border border-slate-300 px-3 py-1.5 hover:bg-slate-50">Sign out</button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-4 md:p-6">
            @if (session('status'))
                <div class="mb-4 rounded-lg bg-green-50 p-3 text-sm text-green-800" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-800" role="alert">
                    <p class="font-medium">Please fix the following:</p>
                    <ul class="mt-1 list-disc pl-5">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
