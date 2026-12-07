@extends('layouts.public', ['pageTitle' => 'Book a Repair'])

@section('content')
<div class="mx-auto max-w-2xl px-4 py-12">
    <h1 class="text-3xl font-bold">Book a Repair</h1>
    <p class="mt-2 text-slate-600">Tell us about your device and the problem. We will contact you with the next steps.</p>

    <form method="POST" action="{{ route('booking.store') }}" class="mt-8 space-y-5" novalidate>
        @csrf

        {{-- Honeypot: hidden from people, tempting to bots --}}
        <div class="hidden" aria-hidden="true">
            <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        </div>

        @php
            $field = 'w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-blue-500 focus:outline-none';
        @endphp

        <div>
            <label for="customer_name" class="block text-sm font-medium">Full name *</label>
            <input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required class="{{ $field }}">
            @error('customer_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="phone" class="block text-sm font-medium">Phone number *</label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required class="{{ $field }}">
                @error('phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-medium">Email (optional)</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" class="{{ $field }}">
                @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="device_brand" class="block text-sm font-medium">Device brand *</label>
                <input id="device_brand" name="device_brand" value="{{ old('device_brand') }}" placeholder="e.g. Apple" required class="{{ $field }}">
                @error('device_brand')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="device_model" class="block text-sm font-medium">Device model *</label>
                <input id="device_model" name="device_model" value="{{ old('device_model') }}" placeholder="e.g. iPhone 13" required class="{{ $field }}">
                @error('device_model')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="service_id" class="block text-sm font-medium">Repair type</label>
            <select id="service_id" name="service_id" class="{{ $field }}">
                <option value="">Not sure / other</option>
                @foreach ($services as $service)
                    <option value="{{ $service->id }}" @selected((int) old('service_id', $selectedService) === $service->id)>{{ $service->title }}</option>
                @endforeach
            </select>
            @error('service_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="problem_description" class="block text-sm font-medium">What is the problem? *</label>
            <textarea id="problem_description" name="problem_description" rows="5" required class="{{ $field }}">{{ old('problem_description') }}</textarea>
            @error('problem_description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="preferred_contact_method" class="block text-sm font-medium">Preferred contact method *</label>
                <select id="preferred_contact_method" name="preferred_contact_method" class="{{ $field }}">
                    @foreach (['phone' => 'Phone call', 'whatsapp' => 'WhatsApp', 'email' => 'Email'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('preferred_contact_method', 'phone') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('preferred_contact_method')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="preferred_date" class="block text-sm font-medium">Preferred appointment date</label>
                <input id="preferred_date" name="preferred_date" type="date" min="{{ now()->toDateString() }}" value="{{ old('preferred_date') }}" class="{{ $field }}">
                @error('preferred_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        @error('website')<p class="text-sm text-red-600">{{ $message }}</p>@enderror

        <button type="submit" class="w-full rounded-full bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700">Submit request</button>
    </form>
</div>
@endsection
