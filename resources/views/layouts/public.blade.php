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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vanilla-cookieconsent@3.0.1/dist/cookieconsent.css">
    <style>
        :root {
            --cc-btn-primary-bg: #2563eb;
            --cc-btn-primary-hover-bg: #1d4ed8;
            --cc-btn-primary-color: #ffffff;
            --cc-btn-primary-border-color: #2563eb;
            --cc-btn-primary-hover-border-color: #1d4ed8;
            --cc-modal-border-radius: 1.25rem;
            --cc-btn-border-radius: 999px;
            --cc-font-family: inherit;
        }
    </style>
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
        @if (Setting::get('footer_signature'))
            <div class="mt-12 flex justify-center border-t border-slate-800/80 pt-8">
                <img src="{{ asset('storage/'.Setting::get('footer_signature')) }}"
                     alt="{{ $company }} signature"
                     class="block h-auto max-h-24 w-full max-w-xs object-contain object-center md:max-h-28 md:max-w-sm">
            </div>
        @endif
    </div>
    <div class="border-t border-slate-800">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-5 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between md:px-8">
            <p>&copy; {{ now()->year }} {{ Setting::get('footer_copyright_text', $company.'. All rights reserved.') }}</p>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                <a href="{{ route('legal.show', 'privacy') }}" class="transition hover:text-white">Privacy</a>
                <a href="{{ route('legal.show', 'terms') }}" class="transition hover:text-white">Terms</a>
                <a href="{{ route('legal.show', 'cookies') }}" class="transition hover:text-white">Cookie Policy</a>
                <button type="button" data-cc="show-preferencesModal" class="font-semibold text-blue-300 transition hover:text-white">Cookie Preferences</button>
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

<script src="https://cdn.jsdelivr.net/npm/vanilla-cookieconsent@3.0.1/dist/cookieconsent.umd.js"></script>
<script>
    CookieConsent.run({
        mode: 'opt-in',
        revision: 1,
        cookie: {
            name: 'edytech_cookie_consent',
            expiresAfterDays: 180,
            sameSite: 'Lax',
            path: '/'
        },
        guiOptions: {
            consentModal: {
                layout: 'box wide',
                position: 'bottom left',
                equalWeightButtons: false,
                flipButtons: true
            },
            preferencesModal: {
                layout: 'box',
                position: 'right',
                equalWeightButtons: false,
                flipButtons: true
            }
        },
        categories: {
            necessary: {
                enabled: true,
                readOnly: true
            },
            analytics: {
                autoClear: {
                    cookies: [
                        { name: /^_ga/ },
                        { name: '_gid' },
                        { name: /^_cl/ }
                    ]
                }
            },
            marketing: {}
        },
        language: {
            default: 'en',
            translations: {
                en: {
                    consentModal: {
                        title: 'Your privacy matters',
                        description: 'EdyTech uses essential cookies to keep this website secure and working. With your permission, we may also use optional analytics and marketing cookies to improve our services. You can change your choices at any time. <a href="{{ route('legal.show', 'cookies') }}" class="cc__link">Read our Cookie Policy</a>.',
                        acceptAllBtn: 'Accept all',
                        acceptNecessaryBtn: 'Reject optional',
                        showPreferencesBtn: 'Manage preferences',
                        footer: '<a href="{{ route('legal.show', 'privacy') }}">Privacy Policy</a> · <a href="{{ route('legal.show', 'terms') }}">Terms &amp; Conditions</a>'
                    },
                    preferencesModal: {
                        title: 'Cookie preferences',
                        acceptAllBtn: 'Accept all',
                        acceptNecessaryBtn: 'Reject optional',
                        savePreferencesBtn: 'Save my choices',
                        closeIconLabel: 'Close preferences',
                        serviceCounterLabel: 'Service|Services',
                        sections: [
                            {
                                title: 'How we use cookies',
                                description: 'Cookies are small files stored on your device. Some are required for the website to function, while optional cookies help us understand website usage or support marketing. Optional categories stay disabled unless you choose to enable them.'
                            },
                            {
                                title: 'Strictly necessary',
                                description: 'These cookies support essential features such as security, session management and remembering your privacy choices. They cannot be switched off.',
                                linkedCategory: 'necessary'
                            },
                            {
                                title: 'Analytics',
                                description: 'Analytics cookies help us understand how visitors use the website so we can improve its performance and content. They are only activated if you give consent.',
                                linkedCategory: 'analytics'
                            },
                            {
                                title: 'Marketing',
                                description: 'Marketing cookies may be used by advertising or campaign tools to measure campaigns and provide more relevant communications. They are only activated if you give consent.',
                                linkedCategory: 'marketing'
                            },
                            {
                                title: 'More information',
                                description: 'For details about the information we collect and how to contact EdyTech, please read our <a class="cc__link" href="{{ route('legal.show', 'privacy') }}">Privacy Policy</a> and <a class="cc__link" href="{{ route('legal.show', 'cookies') }}">Cookie Policy</a>.'
                            }
                        ]
                    }
                }
            }
        }
    });
</script>
</body>
</html>
