@extends('layouts.admin', ['pageTitle' => $service->exists ? 'Edit service' : 'New service'])

@section('content')
@php $input = 'mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none'; @endphp

<form method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" class="max-w-3xl space-y-5 rounded-xl bg-white p-6 shadow-sm">
    @csrf
    @if ($service->exists) @method('PUT') @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <label class="block text-sm font-medium">Title *
            <input name="title" value="{{ old('title', $service->title) }}" required class="{{ $input }}">
        </label>
        <label class="block text-sm font-medium">Category *
            <select name="service_category_id" required class="{{ $input }}">
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected((int) old('service_category_id', $service->service_category_id) === $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </label>
    </div>

    <label class="block text-sm font-medium">URL slug <span class="font-normal text-slate-500">(leave blank to generate from the title)</span>
        <input name="slug" value="{{ old('slug', $service->slug) }}" class="{{ $input }}">
    </label>

    <label class="block text-sm font-medium">Short description *
        <textarea name="short_description" rows="2" required class="{{ $input }}">{{ old('short_description', $service->short_description) }}</textarea>
    </label>

    @foreach (['description' => 'Detailed description', 'common_problems' => 'Common problems', 'symptoms' => 'Symptoms', 'repair_approach' => 'Repair approach', 'warranty_info' => 'Warranty information'] as $name => $label)
        <label class="block text-sm font-medium">{{ $label }}
            <textarea name="{{ $name }}" rows="3" class="{{ $input }}">{{ old($name, $service->{$name}) }}</textarea>
        </label>
    @endforeach

    <div class="grid gap-5 sm:grid-cols-3">
        <label class="block text-sm font-medium">Estimated duration
            <input name="estimated_duration" value="{{ old('estimated_duration', $service->estimated_duration) }}" class="{{ $input }}">
        </label>
        <label class="block text-sm font-medium">Starting price
            <input name="starting_price" type="number" step="0.01" min="0" value="{{ old('starting_price', $service->starting_price) }}" class="{{ $input }}">
        </label>
        <label class="block text-sm font-medium">Price note
            <input name="price_note" value="{{ old('price_note', $service->price_note) }}" class="{{ $input }}">
        </label>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <label class="block text-sm font-medium">SEO title
            <input name="seo_title" value="{{ old('seo_title', $service->seo_title) }}" class="{{ $input }}">
        </label>
        <label class="block text-sm font-medium">Display order
            <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $service->sort_order ?? 0) }}" class="{{ $input }}">
        </label>
    </div>
    <label class="block text-sm font-medium">SEO description
        <textarea name="seo_description" rows="2" class="{{ $input }}">{{ old('seo_description', $service->seo_description) }}</textarea>
    </label>

    <div class="flex flex-wrap gap-6 text-sm">
        <label class="flex items-center gap-2"><input type="checkbox" name="is_available" value="1" @checked(old('is_available', $service->is_available))> Available for booking</label>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $service->is_featured))> Featured on homepage</label>
        @can('publish services')
            <label class="flex items-center gap-2"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $service->is_published))> Published</label>
        @endcan
    </div>

    <div class="flex gap-3">
        <button class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-700">Save</button>
        <a href="{{ route('admin.services.index') }}" class="rounded-lg border border-slate-300 px-5 py-2 text-sm">Cancel</a>
    </div>
</form>
@endsection
