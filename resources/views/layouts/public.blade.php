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
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-800 antialiased">
<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur" x-data="{ open: false }">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
        <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-slate-900">{{ $company }}</a>

        <nav class="hidden items-center gap-6 text-sm font-medium md:flex" aria-label="Primary">
            <a href="{{ route('home') }}" class="hover:text-blue-600">Home</a>
            <a href="{{ route('services.index') }}" class="hover:text-blue-600">Our Services</a>
            <a href="{{ route('faqs.index') }}" class="hover:text-blue-600">FAQs</a>
            <a href="{{ route('contact.create') }}" class="hover:text-blue-600">Contact Us</a>
            @if ($whatsapp)
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="rounded-full border border-green-600 px-4 py-1.5 text-green-700 hover:bg-green-50">WhatsApp Us</a>
            @endif
            <a href="{{ route('booking.create') }}" class="rounded-full bg-blue-600 px-4 py-1.5 text-white hover:bg-blue-700">Book a Repair</a>
        </nav>

        <button type="button" class="md:hidden rounded p-2 text-slate-700" @click="open = !open" :aria-expanded="open" aria-label="Toggle menu">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>
    <nav x-show="open" x-cloak class="border-t border-slate-200 px-4 py-3 text-sm font-medium md:hidden" aria-label="Mobile">
        <div class="flex flex-col gap-3">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('services.index') }}">Our Services</a>
            <a href="{{ route('faqs.index') }}">FAQs</a>
            <a href="{{ route('contact.create') }}">Contact Us</a>
            <a href="{{ route('booking.create') }}" class="rounded-full bg-blue-600 px-4 py-2 text-center text-white">Book a Repair</a>
        </div>
    </nav>
</header>

<main>
    @yield('content')
</main>

<footer class="mt-20 bg-slate-900 text-slate-300">
    <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 md:grid-cols-3">
        <div>
            <p class="text-lg font-semibold text-white">{{ $company }}</p>
            <p class="mt-2 text-sm">{{ Setting::get('default_seo_description') }}</p>
        </div>
        <div class="text-sm">
            <p class="font-semibold text-white">Contact</p>
            <ul class="mt-2 space-y-1">
                @if ($v = Setting::get('phone')) <li>{{ $v }}</li> @endif
                @if ($v = Setting::get('email')) <li>{{ $v }}</li> @endif
                @if ($v = Setting::get('address')) <li>{{ $v }}</li> @endif
            </ul>
        </div>
        <div class="text-sm">
            <p class="font-semibold text-white">Business hours</p>
            <p class="mt-2 whitespace-pre-line">{{ Setting::get('business_hours') }}</p>
        </div>
    </div>
    <div class="border-t border-slate-800 py-4 text-center text-xs">&copy; {{ now()->year }} {{ $company }}. All rights reserved.</div>
</footer>

@if ($whatsapp)
    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"
       class="fixed bottom-5 right-5 z-50 rounded-full bg-green-600 px-4 py-3 text-sm font-semibold text-white shadow-lg hover:bg-green-700">
        WhatsApp
    </a>
@endif
</body>
</html>
