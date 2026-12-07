@extends('layouts.public', ['pageTitle' => 'Contact Us'])

@section('content')
@php
    use App\Models\Setting;
    $field = 'w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-blue-500 focus:outline-none';
@endphp
<div class="mx-auto grid max-w-5xl gap-10 px-4 py-12 md:grid-cols-5">
    <div class="md:col-span-2">
        <h1 class="text-3xl font-bold">Contact Us</h1>
        <ul class="mt-6 space-y-3 text-sm text-slate-700">
            @if ($v = Setting::get('phone')) <li><span class="font-semibold">Phone:</span> {{ $v }}</li> @endif
            @if ($v = Setting::get('email')) <li><span class="font-semibold">Email:</span> {{ $v }}</li> @endif
            @if ($v = Setting::get('address')) <li><span class="font-semibold">Address:</span> {{ $v }}</li> @endif
            @if ($v = Setting::get('business_hours')) <li><span class="font-semibold">Hours:</span> <span class="whitespace-pre-line">{{ $v }}</span></li> @endif
        </ul>
    </div>

    <div class="md:col-span-3">
        @if (session('status'))
            <div class="mb-6 rounded-lg bg-green-50 p-4 text-sm text-green-800" role="status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('contact.store') }}" class="space-y-5" novalidate>
            @csrf
            <div class="hidden" aria-hidden="true">
                <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
            </div>

            <div>
                <label for="name" class="block text-sm font-medium">Full name *</label>
                <input id="name" name="name" value="{{ old('name') }}" required class="{{ $field }}">
                @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="email" class="block text-sm font-medium">Email *</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required class="{{ $field }}">
                    @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium">Phone</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" class="{{ $field }}">
                    @error('phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label for="subject" class="block text-sm font-medium">Subject *</label>
                <input id="subject" name="subject" value="{{ old('subject') }}" required class="{{ $field }}">
                @error('subject')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="message" class="block text-sm font-medium">Message *</label>
                <textarea id="message" name="message" rows="5" required class="{{ $field }}">{{ old('message') }}</textarea>
                @error('message')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            @error('website')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            <button type="submit" class="rounded-full bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700">Send message</button>
        </form>
    </div>
</div>
@endsection
