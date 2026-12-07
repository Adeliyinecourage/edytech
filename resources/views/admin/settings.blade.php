@extends('layouts.admin', ['pageTitle' => 'Website Settings'])

@section('content')
@php $input = 'mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none'; @endphp

<form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-3xl space-y-6">
    @csrf
    @method('PUT')

    @foreach ($groups as $group)
        <section class="rounded-xl bg-white p-6 shadow-sm">
            <h2 class="font-semibold">{{ $group['title'] }}</h2>
            <div class="mt-4 space-y-4">
                @foreach ($group['fields'] as $key => $field)
                    <label class="block text-sm font-medium">{{ $field['label'] }}
                        @if ($field['type'] === 'textarea')
                            <textarea name="{{ $key }}" rows="3" class="{{ $input }}">{{ old($key, $values[$key]) }}</textarea>
                        @else
                            <input type="{{ $field['type'] }}" name="{{ $key }}" value="{{ old($key, $values[$key]) }}" class="{{ $input }}">
                        @endif
                        @isset($field['help'])
                            <span class="mt-1 block text-xs font-normal text-slate-500">{{ $field['help'] }}</span>
                        @endisset
                    </label>
                @endforeach
            </div>
        </section>
    @endforeach

    <button class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-700">Save settings</button>
</form>
@endsection
