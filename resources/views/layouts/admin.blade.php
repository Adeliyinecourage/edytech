<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $pageTitle ?? 'Dashboard' }} | {{ \App\Models\Setting::get('company_name', 'EdyTech') }} Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased" x-data="{ nav: false }">
@php
    $user = auth()->user();
    $companyName = \App\Models\Setting::get('company_name', 'EdyTech');
    $links = [
        ['label' => 'Overview', 'route' => 'admin.dashboard', 'permission' => null, 'pattern' => 'admin.dashboard', 'icon' => 'overview'],
        ['label' => 'Services', 'route' => 'admin.services.index', 'permission' => 'view services', 'pattern' => 'admin.services.*', 'icon' => 'services'],
        ['label' => 'FAQs', 'route' => 'admin.faqs.index', 'permission' => 'view faqs', 'pattern' => 'admin.faqs.*', 'icon' => 'faqs'],
        ['label' => 'Bookings', 'route' => 'admin.bookings.index', 'permission' => 'view bookings', 'pattern' => 'admin.bookings.*', 'icon' => 'bookings'],
        ['label' => 'Team members', 'route' => 'admin.team-members.index', 'permission' => 'manage team', 'pattern' => 'admin.team-members.*', 'icon' => 'team'],
        ['label' => 'Training applications', 'route' => 'admin.training-applications.index', 'permission' => 'view training applications', 'pattern' => 'admin.training-applications.*', 'icon' => 'training'],
        ['label' => 'Legal & Privacy', 'route' => 'admin.legal-pages.index', 'permission' => 'manage legal pages', 'pattern' => 'admin.legal-pages.*', 'icon' => 'legal'],
        ['label' => 'Website settings', 'route' => 'admin.settings.edit', 'permission' => 'manage settings', 'pattern' => 'admin.settings.*', 'icon' => 'settings'],
    ];
@endphp

<div class="min-h-screen lg:flex">
    <div x-cloak x-show="nav" x-transition.opacity class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden" @click="nav = false"></div>

    <aside class="fixed inset-y-0 left-0 z-50 flex w-[272px] -translate-x-full flex-col bg-[#101b2d] text-slate-300 transition-transform duration-200 lg:static lg:z-auto lg:min-h-screen lg:translate-x-0"
           :class="{ 'translate-x-0': nav }" aria-label="Admin sidebar">
        <div class="flex h-[76px] items-center gap-3 border-b border-white/10 px-6">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-500 text-lg font-black text-white shadow-lg shadow-blue-950/40">E</div>
            <div class="min-w-0">
                <p class="truncate text-base font-bold tracking-wide text-white">{{ $companyName }}</p>
                <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-[.2em] text-blue-300">Management portal</p>
            </div>
            <button type="button" class="ml-auto rounded-lg p-2 text-slate-400 hover:bg-white/10 hover:text-white lg:hidden" @click="nav = false" aria-label="Close menu">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </div>

        <div class="px-5 pb-2 pt-7">
            <p class="text-[10px] font-bold uppercase tracking-[.2em] text-slate-500">Workspace</p>
        </div>
        <nav class="flex-1 space-y-1 px-3" aria-label="Main navigation">
            @foreach ($links as $link)
                @if (! $link['permission'] || $user->can($link['permission']))
                    @php $active = request()->routeIs($link['pattern']); @endphp
                    <a href="{{ route($link['route']) }}" @click="nav = false"
                       @class([
                           'group flex items-center gap-3 rounded-xl px-3.5 py-3 text-[13px] font-medium transition',
                           'bg-blue-500 text-white shadow-lg shadow-blue-950/30' => $active,
                           'text-slate-400 hover:bg-white/[0.07] hover:text-white' => ! $active,
                       ])>
                        <span @class(['flex h-8 w-8 items-center justify-center rounded-lg transition', 'bg-white/15 text-white' => $active, 'bg-white/[0.06] text-slate-400 group-hover:text-white' => ! $active])>
                            @if ($link['icon'] === 'overview')
                                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="5" rx="2"/><rect x="13" y="10" width="8" height="11" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/></svg>
                            @elseif ($link['icon'] === 'services')
                                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M9 4V2m6 2V2M9 22v-2m6 2v-2M4 9H2m2 6H2m20-6h-2m2 6h-2M9 9h6v6H9z"/></svg>
                            @elseif ($link['icon'] === 'faqs')
                                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M9.6 9a2.5 2.5 0 1 1 4.2 1.8c-1.2 1.1-1.8 1.3-1.8 3m0 3h.01"/></svg>
                            @elseif ($link['icon'] === 'training')
                                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5z"/><path d="M4 5.5v16M8 7h8m-8 4h8"/></svg>
                            @elseif ($link['icon'] === 'legal')
                                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><path d="M14 3v6h5M9 13h6m-6 4h6"/></svg>
                            @elseif ($link['icon'] === 'team')
                                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            @elseif ($link['icon'] === 'bookings')
                                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18m-13 4h4m-4 3h7"/></svg>
                            @else
                                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.7 1l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.7-1l-1.7.7-1.4-2.4 1.4-1.1a7 7 0 0 1 0-2l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.7-1l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.7 1l1.7-.7 1.4 2.4-1.4 1.1a7 7 0 0 1 0 2Z"/></svg>
                            @endif
                        </span>
                        <span>{{ $link['label'] }}</span>
                        @if ($active)<span class="ml-auto h-1.5 w-1.5 rounded-full bg-white"></span>@endif
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="m-4 rounded-2xl border border-white/10 bg-white/[0.04] p-4">
            <div class="flex items-center gap-2 text-xs font-semibold text-white">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                Admin workspace
            </div>
            <p class="mt-2 text-[11px] leading-5 text-slate-500">Manage repairs, website content and customer enquiries from one place.</p>
        </div>
        <div class="border-t border-white/10 p-4">
            <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-500/20 text-xs font-bold text-blue-200">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-xs font-semibold text-white">{{ $user->name }}</p>
                    <p class="mt-0.5 text-[10px] text-slate-500">Signed in</p>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg p-2 text-slate-400 transition hover:bg-white/10 hover:text-white" title="Sign out" aria-label="Sign out">
                        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 17l5-5-5-5m5 5H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="min-w-0 flex-1">
        <header class="sticky top-0 z-30 flex h-[76px] items-center justify-between border-b border-slate-200/80 bg-white/90 px-4 backdrop-blur-xl sm:px-6 lg:px-9">
            <div class="flex min-w-0 items-center gap-3">
                <button type="button" class="rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-50 lg:hidden" @click="nav = true" aria-label="Open menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="min-w-0">
                    <p class="truncate text-[10px] font-bold uppercase tracking-[.17em] text-slate-400">EdyTech / Admin</p>
                    <h1 class="truncate text-base font-bold text-slate-900 sm:text-lg">{{ $pageTitle ?? 'Dashboard' }}</h1>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="hidden items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700 sm:inline-flex">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 3h7v7m0-7L10 14"/><path d="M19 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h6"/></svg>
                    View website
                </a>
                <div class="hidden h-8 w-px bg-slate-200 sm:block"></div>
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-[1600px] p-4 sm:p-6 lg:p-9">
            @if (session('status'))
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 12 4 4L19 6"/></svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    <p class="font-semibold">Please review the following:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
        <footer class="border-t border-slate-200/80 px-6 py-4 text-center text-[11px] text-slate-400">© {{ date('Y') }} {{ $companyName }}. Admin workspace.</footer>
    </div>
</div>
</body>
</html>
