@extends('layouts.admin', ['pageTitle' => 'Training Application'])

@section('content')
<div class="mb-6"><a href="{{ route('admin.training-applications.index') }}" class="text-sm font-semibold text-blue-700 hover:underline">← All applications</a><h1 class="mt-3 text-2xl font-bold text-slate-950">{{ $application->full_name }}</h1><p class="mt-1 font-mono text-sm text-slate-500">{{ $application->reference }}</p></div>
<div class="grid gap-6 lg:grid-cols-[1fr_340px]">
    <section class="rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="font-bold text-slate-900">Applicant details</h2>
        <dl class="mt-5 grid gap-5 sm:grid-cols-2">
            @foreach(['Email address' => $application->email, 'Phone / WhatsApp' => $application->phone, 'Town / city' => ($application->location ?: 'Not provided'), 'Experience' => ucfirst(str_replace('-', ' ', $application->experience_level)), 'Availability' => ($application->availability ?: 'Not provided')] as $label => $value)
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $label }}</dt><dd class="mt-1 text-sm text-slate-800">{{ $value }}</dd></div>
            @endforeach
        </dl>
        <div class="mt-7 border-t border-slate-100 pt-6"><h3 class="font-semibold text-slate-900">Why they want to join</h3><p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-600">{{ $application->motivation }}</p></div>
    </section>
    <section class="h-fit rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="font-bold text-slate-900">Application review</h2>
        <form method="POST" action="{{ route('admin.training-applications.update', $application) }}" class="mt-5 space-y-4">
            @csrf @method('PUT')
            <div><label for="status" class="mb-1.5 block text-sm font-semibold text-slate-700">Status</label><select id="status" name="status" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">@foreach(['pending','reviewing','contacted','accepted','declined'] as $status)<option value="{{ $status }}" @selected(old('status', $application->status)===$status)>{{ ucfirst($status) }}</option>@endforeach</select></div>
            <div><label for="admin_notes" class="mb-1.5 block text-sm font-semibold text-slate-700">Internal notes</label><textarea id="admin_notes" name="admin_notes" rows="6" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">{{ old('admin_notes', $application->admin_notes) }}</textarea></div>
            <button class="w-full rounded-xl bg-blue-600 px-4 py-3 text-sm font-bold text-white hover:bg-blue-700">Save changes</button>
        </form>
        <p class="mt-4 text-xs text-slate-400">Submitted {{ $application->created_at->format('d M Y, H:i') }}</p>
    </section>
</div>
@endsection
