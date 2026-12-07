@extends('layouts.public', ['pageTitle' => 'Contact Us'])

@section('content')
@php
    use App\\Models\\Setting;

    $phone = Setting::get('phone');
    $email = Setting::get('email');
    $address = Setting::get('address');
    $hours = Setting::get('business_hours');
    $whatsapp = Setting::whatsappUrl();

    $field = 'mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10';
@endphp

{{-- Hero: inline background/color declarations provide a reliable fallback if a utility is missing from the compiled CSS. --}}
<section class="relative isolate overflow-hidden text-white" style="background-color:#020617;background-image:radial-gradient(ellipse at 85% 15%,rgba(37,99,235,.28),transparent 42%),linear-gradient(115deg,#020617 0%,#0f172a 58%,#172554 100%);">
    <div class="mx-auto max-w-7xl px-5 py-16 md:px-8 md:py-24">
        <span class="inline-flex items-center gap-2 rounded-full border border-blue-300/30 bg-blue-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-blue-200">
            <span class="h-2 w-2 rounded-full bg-blue-400"></span>
            We're here to help
        </span>

        <h1 class="mt-6 max-w-3xl text-4xl font-bold tracking-tight md:text-6xl" style="color:#fff;">
            Let's get your technology
            <span style="color:#60a5fa;">back on track.</span>
        </h1>

        <p class="mt-5 max-w-2xl text-base leading-7 md:text-lg" style="color:#cbd5e1;">
            Have a question, need a repair or want to work with us?
            Our team is ready to help you find the right solution.
        </p>
    </div>
</section>

<section class="bg-slate-50">
    <div class="mx-auto grid max-w-7xl gap-10 px-5 py-14 md:grid-cols-5 md:px-8 md:py-20">

        {{-- Contact information --}}
        <aside class="space-y-8 md:col-span-2">
            <div>
                <p class="text-sm font-bold uppercase tracking-widest text-blue-600">Get in touch</p>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Contact our team</h2>
                <p class="mt-3 text-sm leading-7 text-slate-600">
                    Whether you need technical support, a repair consultation or general information,
                    we'd love to hear from you.
                </p>
            </div>

            <div class="space-y-4">
                @if ($phone)
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"
                       class="flex gap-4 rounded-2xl border border-slate-200 bg-white p-5 transition hover:-translate-y-0.5 hover:border-blue-300 hover:shadow-md">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600" aria-hidden="true">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a2 2 0 011.94 1.5l.7 2.8a2 2 0 01-.57 1.95l-1.5 1.5a16 16 0 006.36 6.36l1.5-1.5a2 2 0 011.95-.57l2.8.7A2 2 0 0121 17.72V21a2 2 0 01-2 2h-1C9.16 23 3 16.84 3 9V5z"/></svg>
                        </span>
                        <span class="min-w-0">
                            <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Call us</span>
                            <span class="mt-1 block break-words font-semibold text-slate-900">{{ $phone }}</span>
                        </span>
                    </a>
                @endif

                @if ($email)
                    <a href="mailto:{{ $email }}"
                       class="flex gap-4 rounded-2xl border border-slate-200 bg-white p-5 transition hover:-translate-y-0.5 hover:border-blue-300 hover:shadow-md">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600" aria-hidden="true">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </span>
                        <span class="min-w-0">
                            <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Email us</span>
                            <span class="mt-1 block break-all font-semibold text-slate-900">{{ $email }}</span>
                        </span>
                    </a>
                @endif

                @if ($address)
                    <div class="flex gap-4 rounded-2xl border border-slate-200 bg-white p-5">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600" aria-hidden="true">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21s8-4.5 8-11a8 8 0 10-16 0c0 6.5 8 11 8 11z"/><circle cx="12" cy="10" r="2.5" stroke-width="1.8"/></svg>
                        </span>
                        <span>
                            <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Visit us</span>
                            <span class="mt-1 block text-sm font-semibold leading-6 text-slate-900">{{ $address }}</span>
                        </span>
                    </div>
                @endif

                @if ($hours)
                    <div class="flex gap-4 rounded-2xl border border-slate-200 bg-white p-5">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600" aria-hidden="true">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke-width="1.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 7v5l3 2"/></svg>
                        </span>
                        <span>
                            <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Business hours</span>
                            <span class="mt-1 block whitespace-pre-line text-sm font-medium leading-6 text-slate-900">{{ $hours }}</span>
                        </span>
                    </div>
                @endif

                @unless ($phone || $email || $address || $hours)
                    <div class="rounded-2xl border border-slate-200 bg-white p-5">
                        <p class="font-semibold text-slate-900">Contact details coming soon</p>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Our contact information is being updated. Please send us a message using the form and our team will get back to you.
                        </p>
                    </div>
                @endunless
            </div>

            @if ($whatsapp)
                <div class="rounded-2xl bg-blue-600 p-6 text-white">
                    <h3 class="text-lg font-bold">Need quick assistance?</h3>
                    <p class="mt-2 text-sm leading-6 text-blue-100">Chat directly with our team for assistance with your repair enquiry.</p>
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer"
                       class="mt-5 inline-flex items-center gap-2 rounded-full bg-white px-5 py-3 text-sm font-bold text-blue-700 transition hover:bg-blue-50">
                        Chat on WhatsApp <span aria-hidden="true">↗</span>
                    </a>
                </div>
            @endif
        </aside>

        {{-- Contact form --}}
        <div class="md:col-span-3">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm md:p-10">
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-slate-900">Send us a message</h2>
                    <p class="mt-2 text-sm text-slate-500">Fill in the form below and we'll get back to you.</p>
                </div>

                @if (session('status'))
                    <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="space-y-5">
                    @csrf

                    {{-- Honeypot field; keep the controller-side validation in place too. --}}
                    <div class="hidden" aria-hidden="true">
                        <label for="website">Website</label>
                        <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div>
                        <label for="name" class="text-sm font-semibold text-slate-700">Full name *</label>
                        <input id="name" name="name" value="{{ old('name') }}" required autocomplete="name"
                               placeholder="Enter your full name" class="{{ $field }}">
                        @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="email" class="text-sm font-semibold text-slate-700">Email address *</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                                   autocomplete="email" placeholder="you@example.com" class="{{ $field }}">
                            @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="phone" class="text-sm font-semibold text-slate-700">Phone number</label>
                            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}"
                                   autocomplete="tel" placeholder="+233 XX XXX XXXX" class="{{ $field }}">
                            @error('phone') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="subject" class="text-sm font-semibold text-slate-700">Subject *</label>
                        <input id="subject" name="subject" value="{{ old('subject') }}" required
                               placeholder="How can we help?" class="{{ $field }}">
                        @error('subject') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="message" class="text-sm font-semibold text-slate-700">Your message *</label>
                        <textarea id="message" name="message" rows="5" required
                                  placeholder="Tell us a little more about what you need..."
                                  class="{{ $field }}">{{ old('message') }}</textarea>
                        @error('message') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    @error('website') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

                    <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-3 rounded-xl bg-blue-600 px-6 py-4 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700 sm:w-auto">
                        Send message <span aria-hidden="true">→</span>
                    </button>

                    <p class="text-xs text-slate-400">
                        By submitting this form, you agree to be contacted regarding your enquiry.
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
