@php
    use App\Models\Setting;

    $company = Setting::get('company_name', 'EdyTech');
    $whatsapp = Setting::whatsappUrl();
    $title = trim(($pageTitle ?? '') ?: Setting::get('default_seo_title', $company));
    $description = ($pageDescription ?? null) ?: Setting::get('default_seo_description');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @if ($description)
        <meta name="description" content="{{ $description }}">
    @endif
    @if (Setting::get('favicon'))
        <link rel="icon" href="{{ asset('storage/'.Setting::get('favicon')) }}">
    @endif
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-800 antialiased">
<header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 shadow-sm shadow-slate-900/[0.03] backdrop-blur-xl"
        x-data="{ open: false }"
        @keydown.escape.window="open = false">
    <div class="mx-auto flex h-[76px] max-w-7xl items-center justify-between px-5 md:px-8">

        {{-- Brand --}}
        <a href="{{ route('home') }}" class="group inline-flex min-w-0 items-center gap-3" aria-label="{{ $company }} home">
            @if (Setting::get('header_logo'))
                <img src="{{ asset('storage/'.Setting::get('header_logo')) }}" alt="{{ $company }}" class="block h-10 w-36 shrink-0 object-contain object-left">
            @else
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-600/20 transition duration-200 group-hover:-translate-y-0.5 group-hover:bg-blue-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M5 4.5h14M5 4.5v15M5 12h11M5 19.5h14" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
                        <path d="M16 8.5l3 3.5-3 3.5" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="truncate text-xl font-extrabold tracking-tight text-slate-950 sm:text-[22px]">{{ $company }}</span>
            @endif
        </a>

        {{-- Desktop navigation --}}
        <nav class="hidden items-center gap-1 lg:flex" aria-label="Primary navigation">
            <a href="{{ route('home') }}"
               @class(['rounded-full px-4 py-2.5 text-sm font-semibold transition-colors', 'bg-blue-50 text-blue-700' => request()->routeIs('home'), 'text-slate-600 hover:bg-slate-50 hover:text-blue-700' => !request()->routeIs('home')])>
                Home
            </a>
            <a href="{{ route('about') }}"
               class="rounded-full px-4 py-2.5 text-sm font-semibold text-slate-600 transition-colors hover:bg-slate-50 hover:text-blue-700">
                About Us
            </a>
            <a href="{{ route('services.index') }}"
               @class(['rounded-full px-4 py-2.5 text-sm font-semibold transition-colors', 'bg-blue-50 text-blue-700' => request()->routeIs('services.*'), 'text-slate-600 hover:bg-slate-50 hover:text-blue-700' => !request()->routeIs('services.*')])>
                Our Services
            </a>
            <a href="{{ route('training.apply') }}"
               @class(['rounded-full px-4 py-2.5 text-sm font-semibold transition-colors', 'bg-blue-50 text-blue-700' => request()->routeIs('training.*'), 'text-slate-600 hover:bg-slate-50 hover:text-blue-700' => !request()->routeIs('training.*')])>
                Microsoldering Training
            </a>
            <a href="{{ route('faqs.index') }}"
               @class(['rounded-full px-4 py-2.5 text-sm font-semibold transition-colors', 'bg-blue-50 text-blue-700' => request()->routeIs('faqs.*'), 'text-slate-600 hover:bg-slate-50 hover:text-blue-700' => !request()->routeIs('faqs.*')])>
                FAQs
            </a>
            <a href="{{ route('contact.create') }}"
               @class(['rounded-full px-4 py-2.5 text-sm font-semibold transition-colors', 'bg-blue-50 text-blue-700' => request()->routeIs('contact.*'), 'text-slate-600 hover:bg-slate-50 hover:text-blue-700' => !request()->routeIs('contact.*')])>
                Contact Us
            </a>

            <span class="mx-3 h-7 w-px bg-slate-200" aria-hidden="true"></span>

            @if ($whatsapp)
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer"
                   class="mr-2 inline-flex items-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-green-50 hover:text-green-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M20.52 3.48A11.82 11.82 0 0012.08 0C5.52 0 .18 5.34.18 11.9c0 2.1.55 4.15 1.6 5.96L.08 24l6.3-1.65a11.9 11.9 0 005.7 1.45h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.47-8.42zM12.09 21.8h-.01a9.9 9.9 0 01-5.04-1.38l-.36-.21-3.74.98 1-3.65-.24-.38a9.85 9.85 0 01-1.52-5.26c0-5.46 4.45-9.9 9.92-9.9a9.83 9.83 0 017.01 2.9 9.83 9.83 0 012.9 7.02c0 5.47-4.45 9.92-9.92 9.92zm5.44-7.42c-.3-.15-1.77-.87-2.05-.97-.28-.1-.48-.15-.68.15-.2.3-.78.97-.95 1.17-.18.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.47-.89-.8-1.49-1.78-1.67-2.08-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.38-.03-.53-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.53.08-.8.38-.28.3-1.05 1.02-1.05 2.49s1.08 2.89 1.23 3.09c.15.2 2.12 3.24 5.14 4.54.72.31 1.28.5 1.72.64.72.23 1.37.2 1.89.12.58-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.13-.27-.2-.57-.35z"/>
                    </svg>
                    WhatsApp
                </a>
            @endif

            <a href="{{ route('booking.create') }}"
               class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition duration-200 hover:-translate-y-0.5 hover:bg-blue-700 hover:shadow-blue-600/30 focus:outline-none focus:ring-4 focus:ring-blue-600/20">
                Book a Repair
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                </svg>
            </a>
        </nav>

        {{-- Mobile menu toggle --}}
        <button type="button"
                class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-600/10 lg:hidden"
                @click="open = !open"
                :aria-expanded="open.toString()"
                aria-controls="mobile-navigation"
                :aria-label="open ? 'Close navigation menu' : 'Open navigation menu'">
            <svg x-show="!open" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/>
            </svg>
            <svg x-show="open" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18"/>
            </svg>
        </button>
    </div>

    {{-- Mobile navigation --}}
    <div id="mobile-navigation" x-show="open" x-cloak x-transition.origin.top
         @click.outside="open = false"
         class="border-t border-slate-100 bg-white px-5 pb-5 pt-3 shadow-xl shadow-slate-900/5 lg:hidden">
        <nav class="mx-auto flex max-w-7xl flex-col gap-1" aria-label="Mobile navigation">
            <a href="{{ route('home') }}" @click="open = false"
               @class(['rounded-xl px-4 py-3 text-sm font-semibold transition', 'bg-blue-50 text-blue-700' => request()->routeIs('home'), 'text-slate-700 hover:bg-slate-50' => !request()->routeIs('home')])>
                Home
            </a>
            <a href="{{ route('about') }}" @click="open = false"
               class="rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                About Us
            </a>
            <a href="{{ route('services.index') }}" @click="open = false"
               @class(['rounded-xl px-4 py-3 text-sm font-semibold transition', 'bg-blue-50 text-blue-700' => request()->routeIs('services.*'), 'text-slate-700 hover:bg-slate-50' => !request()->routeIs('services.*')])>
                Our Services
            </a>
            <a href="{{ route('training.apply') }}" @click="open = false"
               @class(['rounded-xl px-4 py-3 text-sm font-semibold transition', 'bg-blue-50 text-blue-700' => request()->routeIs('training.*'), 'text-slate-700 hover:bg-slate-50' => !request()->routeIs('training.*')])>
                Microsoldering Training
            </a>
            <a href="{{ route('faqs.index') }}" @click="open = false"
               @class(['rounded-xl px-4 py-3 text-sm font-semibold transition', 'bg-blue-50 text-blue-700' => request()->routeIs('faqs.*'), 'text-slate-700 hover:bg-slate-50' => !request()->routeIs('faqs.*')])>
                FAQs
            </a>
            <a href="{{ route('contact.create') }}" @click="open = false"
               @class(['rounded-xl px-4 py-3 text-sm font-semibold transition', 'bg-blue-50 text-blue-700' => request()->routeIs('contact.*'), 'text-slate-700 hover:bg-slate-50' => !request()->routeIs('contact.*')])>
                Contact Us
            </a>

            @if ($whatsapp)
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" @click="open = false"
                   class="mt-2 inline-flex items-center justify-center gap-2 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-700">
                    WhatsApp Us
                </a>
            @endif

            <a href="{{ route('booking.create') }}" @click="open = false"
               class="mt-2 inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                Book a Repair
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                </svg>
            </a>
        </nav>
    </div>
</header>

<main>
    @yield('content')
</main>

@php
    $footerLinks = [];
    for ($i = 1; $i <= 4; $i++) {
        $label = Setting::get("footer_link_{$i}_label");
        $url = Setting::get("footer_link_{$i}_url");
        if ($label && $url) {
            $footerLinks[] = ['label' => $label, 'url' => $url];
        }
    }
    $socialLinks = [
        'Facebook' => Setting::get('footer_facebook_url'),
        'Instagram' => Setting::get('footer_instagram_url'),
        'TikTok' => Setting::get('footer_tiktok_url'),
        'YouTube' => Setting::get('footer_youtube_url'),
    ];
@endphp

<footer class="mt-20 bg-slate-950 text-slate-300">
    <div class="mx-auto max-w-7xl px-5 py-14 md:px-8">
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
            <div class="lg:col-span-1">
                <a href="{{ route('home') }}" class="inline-flex items-center">
                    @if (Setting::get('footer_logo'))
                        <img src="{{ asset('storage/'.Setting::get('footer_logo')) }}" alt="{{ $company }}" class="block h-12 w-40 object-contain object-left">
                    @else
                        <span class="inline-flex items-center gap-3 text-xl font-extrabold tracking-tight text-white">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-sm font-black">E</span>
                            {{ $company }}
                        </span>
                    @endif
                </a>
                @if (Setting::get('footer_tagline'))
                    <p class="mt-4 text-sm font-semibold text-blue-300">{{ Setting::get('footer_tagline') }}</p>
                @endif
                <p class="mt-3 max-w-sm text-sm leading-7 text-slate-400">{{ Setting::get('footer_about', Setting::get('default_seo_description')) }}</p>
                @if (Setting::get('footer_signature'))
                    <img src="{{ asset('storage/'.Setting::get('footer_signature')) }}" alt="{{ $company }} signature" class="mt-5 block h-8 w-36 object-contain object-left">
                @endif
                <div class="mt-5 flex flex-wrap gap-3 text-sm">
                    @foreach ($socialLinks as $network => $url)
                        @if ($url)
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="rounded-full border border-slate-700 px-3 py-1.5 text-slate-300 transition hover:border-blue-400 hover:text-white">{{ $network }}</a>
                        @endif
                    @endforeach
                </div>
            </div>

            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">{{ Setting::get('footer_services_heading', 'Our Services') }}</h2>
                @php
                    $footerServices = [];
                    for ($i = 1; $i <= 3; $i++) {
                        $label = Setting::get("footer_service_{$i}_label");
                        $url = Setting::get("footer_service_{$i}_url");
                        if ($label && $url) {
                            $footerServices[] = ['label' => $label, 'url' => str_contains(strtolower($label), 'training') ? route('training.apply') : $url];
                        }
                    }
                @endphp
                <ul class="mt-5 space-y-3 text-sm">
                    @forelse ($footerServices as $link)
                        <li><a href="{{ $link['url'] }}" class="transition hover:text-white">{{ $link['label'] }}</a></li>
                    @empty
                        <li><a href="{{ route('services.index') }}" class="transition hover:text-white">Phone Repair</a></li>
                        <li><a href="{{ route('services.index') }}" class="transition hover:text-white">Microsoldering</a></li>
                        <li><a href="{{ route('training.apply') }}" class="transition hover:text-white">Microsoldering Training</a></li>
                    @endforelse
                </ul>
            </div>

            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">{{ Setting::get('footer_company_heading', 'Explore') }}</h2>
                <ul class="mt-5 space-y-3 text-sm">
                    @if (count($footerLinks))
                        @foreach ($footerLinks as $link)
                            <li><a href="{{ $link['url'] }}" class="transition hover:text-white">{{ $link['label'] }}</a></li>
                        @endforeach
                    @else
                        <li><a href="{{ route('home') }}" class="transition hover:text-white">Home</a></li>
                        <li><a href="{{ route('faqs.index') }}" class="transition hover:text-white">FAQs</a></li>
                        <li><a href="{{ route('contact.create') }}" class="transition hover:text-white">Contact Us</a></li>
                    @endif
                </ul>
            </div>

            <div class="text-sm">
                <h2 class="font-bold uppercase tracking-wider text-white">{{ Setting::get('footer_contact_heading', 'Get in touch') }}</h2>
                <ul class="mt-5 space-y-3 text-slate-400">
                    @if ($v = Setting::get('phone'))
                        <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $v) }}" class="transition hover:text-white">{{ $v }}</a></li>
                    @endif
                    @if ($v = Setting::get('email'))
                        <li><a href="mailto:{{ $v }}" class="transition hover:text-white">{{ $v }}</a></li>
                    @endif
                    @if ($v = Setting::get('address'))
                        <li class="whitespace-pre-line">{{ $v }}</li>
                    @endif
                    @if ($v = Setting::get('business_hours'))
                        <li class="whitespace-pre-line pt-2 text-slate-500">{{ $v }}</li>
                    @endif
                </ul>
                @if ($whatsapp)
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex rounded-full bg-blue-600 px-4 py-2.5 font-semibold text-white transition hover:bg-blue-500">Chat with us</a>
                @endif
            </div>
        </div>
    </div>
    <div class="border-t border-slate-800">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-5 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between md:px-8">
            <p>&copy; {{ now()->year }} {{ Setting::get('footer_copyright_text', $company.'. All rights reserved.') }}</p>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                <a href="{{ route('legal.show', 'privacy') }}" class="transition hover:text-white">Privacy</a>
                <a href="{{ route('legal.show', 'terms') }}" class="transition hover:text-white">Terms</a>
                <a href="{{ route('legal.show', 'cookies') }}" class="transition hover:text-white">Cookie Policy</a>
                <button type="button" id="open-cookie-preferences" class="font-semibold text-blue-300 transition hover:text-white">Cookie Preferences</button>
            </div>
            <p>Phone Repair <span class="px-1 text-slate-700">·</span> Microsoldering <span class="px-1 text-slate-700">·</span> Training</p>
        </div>
    </div>
</footer>

@if ($whatsapp)
    <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp"
       class="fixed bottom-5 right-5 z-40 rounded-full bg-green-600 px-4 py-3 text-sm font-semibold text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-green-700">
        WhatsApp
    </a>
@endif

<div id="cookie-notice" class="fixed inset-x-4 bottom-4 z-[70] mx-auto hidden max-w-4xl rounded-2xl border border-slate-200 bg-white p-5 shadow-2xl shadow-slate-950/20 md:p-6" role="dialog" aria-label="Cookie preferences" aria-live="polite">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div class="max-w-2xl">
            <p class="font-bold text-slate-900">Your privacy matters</p>
            <p class="mt-1 text-sm leading-6 text-slate-600">We use essential cookies to keep this website working. With your permission, optional analytics or marketing technologies may also be used. You can change your choice at any time.</p>
            <a href="{{ route('legal.show', 'cookies') }}" class="mt-2 inline-block text-xs font-semibold text-blue-700 hover:underline">Read our Cookie Policy</a>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" id="cookie-reject" class="rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Reject optional</button>
            <button type="button" id="cookie-customise" class="rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Customise</button>
            <button type="button" id="cookie-accept" class="rounded-xl bg-blue-600 px-3.5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Accept all</button>
        </div>
    </div>
</div>
<div id="cookie-settings" class="fixed inset-0 z-[80] hidden items-center justify-center bg-slate-950/60 p-4" role="dialog" aria-modal="true" aria-labelledby="cookie-settings-title">
    <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl">
        <h2 id="cookie-settings-title" class="text-xl font-bold text-slate-900">Cookie preferences</h2>
        <p class="mt-2 text-sm leading-6 text-slate-600">Essential storage is always active because it supports core website functions. Choose whether to allow optional categories.</p>
        <div class="mt-5 space-y-4">
            <label class="flex items-start justify-between gap-4 rounded-xl border border-slate-200 p-4">
                <span><strong class="block text-sm text-slate-900">Essential</strong><span class="mt-1 block text-xs leading-5 text-slate-500">Security, sessions and remembering your consent choice.</span></span>
                <input type="checkbox" checked disabled class="mt-1 h-4 w-4">
            </label>
            <label class="flex items-start justify-between gap-4 rounded-xl border border-slate-200 p-4">
                <span><strong class="block text-sm text-slate-900">Analytics</strong><span class="mt-1 block text-xs leading-5 text-slate-500">Helps us understand how visitors use the website.</span></span>
                <input id="cookie-analytics" type="checkbox" class="mt-1 h-4 w-4 rounded border-slate-300 text-blue-600">
            </label>
            <label class="flex items-start justify-between gap-4 rounded-xl border border-slate-200 p-4">
                <span><strong class="block text-sm text-slate-900">Marketing</strong><span class="mt-1 block text-xs leading-5 text-slate-500">Allows marketing and advertising technologies, if installed.</span></span>
                <input id="cookie-marketing" type="checkbox" class="mt-1 h-4 w-4 rounded border-slate-300 text-blue-600">
            </label>
        </div>
        <div class="mt-6 flex flex-wrap justify-end gap-2">
            <button type="button" id="cookie-settings-cancel" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700">Cancel</button>
            <button type="button" id="cookie-save" class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Save my choices</button>
        </div>
    </div>
</div>
<script>
(function () {
    const key = 'edytech_cookie_consent_v1';
    const notice = document.getElementById('cookie-notice');
    const modal = document.getElementById('cookie-settings');
    const analytics = document.getElementById('cookie-analytics');
    const marketing = document.getElementById('cookie-marketing');
    if (!notice || !modal) return;

    let saved = null;
    try { saved = JSON.parse(localStorage.getItem(key) || 'null'); } catch (e) {}
    const showNotice = () => notice.classList.remove('hidden');
    const hideNotice = () => notice.classList.add('hidden');
    const openSettings = () => {
        const current = readConsent();
        analytics.checked = !!current.analytics;
        marketing.checked = !!current.marketing;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };
    const closeSettings = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };
    const readConsent = () => {
        try { return JSON.parse(localStorage.getItem(key) || '{}'); } catch (e) { return {}; }
    };
    const loadConsentedScripts = (record) => {
        document.querySelectorAll('script[type="text/plain"][data-consent]').forEach((placeholder) => {
            const category = placeholder.dataset.consent;
            if (!record[category] || placeholder.dataset.loaded === 'true') return;
            const script = document.createElement('script');
            Array.from(placeholder.attributes).forEach((attribute) => {
                if (attribute.name.startsWith('data-') && attribute.name !== 'data-consent' && attribute.name !== 'data-loaded') {
                    script.setAttribute(attribute.name.replace(/^data-/, ''), attribute.value);
                }
            });
            if (placeholder.dataset.src) script.src = placeholder.dataset.src;
            else script.textContent = placeholder.textContent;
            placeholder.dataset.loaded = 'true';
            placeholder.parentNode.insertBefore(script, placeholder.nextSibling);
        });
    };
    const applyConsent = (consent) => {
        const record = { essential: true, analytics: !!consent.analytics, marketing: !!consent.marketing, savedAt: new Date().toISOString(), version: 1 };
        localStorage.setItem(key, JSON.stringify(record));
        hideNotice();
        closeSettings();
        window.edytechCookieConsent = record;
        loadConsentedScripts(record);
        document.dispatchEvent(new CustomEvent('edytech:consent-updated', { detail: record }));
    };

    window.edytechCookieConsent = saved || null;
    if (!saved) showNotice();
    else if (saved.version === 1) {
        loadConsentedScripts(saved);
        document.dispatchEvent(new CustomEvent('edytech:consent-updated', { detail: saved }));
    } else showNotice();

    document.getElementById('cookie-accept').addEventListener('click', () => applyConsent({ analytics: true, marketing: true }));
    document.getElementById('cookie-reject').addEventListener('click', () => applyConsent({ analytics: false, marketing: false }));
    document.getElementById('cookie-customise').addEventListener('click', openSettings);
    document.getElementById('cookie-settings-cancel').addEventListener('click', closeSettings);
    document.getElementById('cookie-save').addEventListener('click', () => applyConsent({ analytics: analytics.checked, marketing: marketing.checked }));
    document.getElementById('open-cookie-preferences').addEventListener('click', openSettings);
    modal.addEventListener('click', (event) => { if (event.target === modal) closeSettings(); });
})();
</script>

</body>
</html>
