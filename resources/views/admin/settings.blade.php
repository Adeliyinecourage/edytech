@extends('layouts.admin', ['pageTitle' => 'Website Settings'])

@section('content')
@php $input = 'mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100'; @endphp
<div class="mb-6"><p class="text-sm text-slate-500">Site management</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Website settings</h1><p class="mt-1 text-sm text-slate-500">Manage your public website identity, contact details and page content.</p></div>
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @method('PUT')
    @foreach ($groups as $group)
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-slate-50/70 px-5 py-4"><h2 class="font-semibold text-slate-900">{{ $group['title'] }}</h2><p class="mt-0.5 text-xs text-slate-500">Changes in this section appear on the public website where applicable.</p></div>
            <div class="grid gap-5 p-5 md:grid-cols-2">
                @foreach ($group['fields'] as $key => $field)
                    <label class="block text-sm font-semibold text-slate-700 {{ $field['type'] === 'textarea' ? 'md:col-span-2' : '' }}">{{ $field['label'] }}
                        @if ($field['type'] === 'textarea')
                            <textarea name="{{ $key }}" rows="4" class="{{ $input }} font-normal">{{ old($key, $values[$key]) }}</textarea>
                        @elseif ($field['type'] === 'file')
                            @if (!empty($values[$key]))
                                <span class="mt-3 flex items-center gap-3 rounded-xl border border-slate-100 bg-slate-50 p-3"><img src="{{ asset('storage/'.$values[$key]) }}" alt="{{ $field['label'] }} preview" class="max-h-16 max-w-48 rounded-lg border border-slate-200 bg-white object-contain p-2"><span class="text-xs font-medium text-slate-500">Current file</span></span>
                            @endif
                            <input type="file" name="{{ $key }}" accept="{{ $key === 'favicon' ? '.png,.ico,image/png' : 'image/png,image/jpeg,image/webp' }}" class="{{ $input }} font-normal">
                            @if ($key === 'footer_signature' && !empty($values[$key]))
                                <span class="mt-3 flex items-center gap-2 text-xs font-medium text-red-700">
                                    <input type="checkbox" name="remove_footer_signature" value="1" class="rounded border-slate-300 text-red-600 focus:ring-red-500">
                                    Remove current footer signature
                                </span>
                            @endif
                        @else
                            <input type="{{ $field['type'] }}" name="{{ $key }}" value="{{ old($key, $values[$key]) }}" class="{{ $input }} font-normal">
                        @endif
                        @isset($field['help'])<span class="mt-1.5 block text-xs font-normal leading-relaxed text-slate-500">{{ $field['help'] }}</span>@endisset
                    </label>
                @endforeach
            </div>
        </section>
    @endforeach
    <div class="sticky bottom-4 flex items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white/95 p-4 shadow-lg backdrop-blur"><p class="text-xs text-slate-500">Remember to save your changes before leaving this page.</p><button class="shrink-0 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">Save settings</button></div>
</form>
@endsection