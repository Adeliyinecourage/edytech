@extends('layouts.admin', ['pageTitle' => $service->exists ? 'Edit service' : 'New service'])

@section('content')
@php $input = 'mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-normal text-slate-800 outline-none focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100'; @endphp
<div class="mb-6"><a href="{{ route('admin.services.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">← Back to services</a><h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">{{ $service->exists ? 'Edit service' : 'Create a service' }}</h1><p class="mt-1 text-sm text-slate-500">Add the information customers need to understand this repair service.</p></div>
<form method="POST" enctype="multipart/form-data" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" class="space-y-5">
    @csrf
    @if ($service->exists) @method('PUT') @endif
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="font-semibold text-slate-900">Service details</h2><p class="mt-1 text-xs text-slate-500">Basic information shown on the website.</p>
        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <label class="block text-sm font-semibold text-slate-700">Title *<input name="title" value="{{ old('title', $service->title) }}" required class="{{ $input }}"></label>
            <label class="block text-sm font-semibold text-slate-700">Category *<select name="service_category_id" required class="{{ $input }}">@foreach ($categories as $c)<option value="{{ $c->id }}" @selected((int) old('service_category_id', $service->service_category_id) === $c->id)>{{ $c->name }}</option>@endforeach</select></label>
            <label class="block text-sm font-semibold text-slate-700 sm:col-span-2">URL slug <span class="font-normal text-slate-400">(optional — generated from the title if left blank)</span><input name="slug" value="{{ old('slug', $service->slug) }}" placeholder="iphone-screen-repair" class="{{ $input }}"><span class="mt-1 block text-xs font-normal text-slate-500">Use words or a URL-friendly slug. Spaces and special characters are automatically converted to hyphens.</span></label>
            <label class="block text-sm font-semibold text-slate-700 sm:col-span-2">Short description *<textarea name="short_description" rows="2" required class="{{ $input }}">{{ old('short_description', $service->short_description) }}</textarea></label>
        </div>
    </section>
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="font-semibold text-slate-900">Service image</h2>
        <p class="mt-1 text-xs text-slate-500">Upload a clear photo that represents this service. JPG, PNG or WebP, maximum 3 MB. Images are optional.</p>
        @if ($service->main_image)
            <div class="mt-4"><p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Current image</p><img src="{{ asset('storage/'.$service->main_image) }}" alt="{{ $service->title }}" class="h-48 w-full max-w-md rounded-xl border border-slate-200 object-cover"></div>
        @endif
        <label class="mt-4 block text-sm font-semibold text-slate-700">Choose image<input type="file" name="main_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="{{ $input }} file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-blue-700"></label>
        <p class="mt-2 text-xs text-slate-500">Leaving this empty keeps the current image when editing.</p>
        @error('main_image')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
    </section>
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><h2 class="font-semibold text-slate-900">Repair information</h2><div class="mt-5 grid gap-5">
        @foreach (['description' => 'Detailed description', 'common_problems' => 'Common problems', 'symptoms' => 'Symptoms', 'repair_approach' => 'Repair approach', 'warranty_info' => 'Warranty information'] as $name => $label)
            <label class="block text-sm font-semibold text-slate-700">{{ $label }}<textarea name="{{ $name }}" rows="3" class="{{ $input }}">{{ old($name, $service->{$name}) }}</textarea></label>
        @endforeach
    </div></section>
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><h2 class="font-semibold text-slate-900">Pricing, availability & search</h2><div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        <label class="block text-sm font-semibold text-slate-700">Estimated duration<input name="estimated_duration" value="{{ old('estimated_duration', $service->estimated_duration) }}" class="{{ $input }}"></label>
        <label class="block text-sm font-semibold text-slate-700">Starting price<input name="starting_price" type="number" step="0.01" min="0" value="{{ old('starting_price', $service->starting_price) }}" class="{{ $input }}"></label>
        <label class="block text-sm font-semibold text-slate-700">Price note<input name="price_note" value="{{ old('price_note', $service->price_note) }}" class="{{ $input }}"></label>
        <label class="block text-sm font-semibold text-slate-700">SEO title<input name="seo_title" value="{{ old('seo_title', $service->seo_title) }}" class="{{ $input }}"></label>
        <label class="block text-sm font-semibold text-slate-700">Display order<input name="sort_order" type="number" min="0" value="{{ old('sort_order', $service->sort_order ?? 0) }}" class="{{ $input }}"></label>
        <label class="block text-sm font-semibold text-slate-700 lg:col-span-3">SEO description<textarea name="seo_description" rows="2" class="{{ $input }}">{{ old('seo_description', $service->seo_description) }}</textarea></label>
    </div>
    <div class="mt-5 flex flex-wrap gap-x-6 gap-y-3 border-t border-slate-100 pt-5 text-sm text-slate-700">
        <label class="flex items-center gap-2"><input type="checkbox" name="is_available" value="1" @checked(old('is_available', $service->is_available)) class="rounded border-slate-300 text-blue-600"> Available for booking</label>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $service->is_featured)) class="rounded border-slate-300 text-blue-600"> Featured on homepage</label>
        @can('publish services')<label class="flex items-center gap-2"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $service->is_published)) class="rounded border-slate-300 text-blue-600"> Published</label>@endcan
    </div></section>
    <div class="flex flex-wrap justify-end gap-3"><a href="{{ route('admin.services.index') }}" class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancel</a><button class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">Save service</button></div>
</form>
@endsection