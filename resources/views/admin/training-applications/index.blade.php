@extends('layouts.admin', ['pageTitle' => 'Training Applications'])

@section('content')
<div class="mb-6"><p class="text-sm text-slate-500">Training programme</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Microsoldering applications</h1><p class="mt-1 text-sm text-slate-500">Review and manage prospective student applications.</p></div>
<div class="mb-5 grid gap-4 sm:grid-cols-3">
    @foreach (['pending' => 'Pending', 'reviewing' => 'Reviewing', 'accepted' => 'Accepted'] as $status => $label)
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">{{ $label }}</p><p class="mt-2 text-3xl font-bold text-slate-900">{{ \App\Models\TrainingApplication::where('status', $status)->count() }}</p></div>
    @endforeach
</div>
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <form method="GET" class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row">
        <input name="q" value="{{ request('q') }}" placeholder="Search name, reference, phone or email" class="min-w-0 flex-1 rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
        <select name="status" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm"><option value="">All statuses</option>@foreach (['pending','reviewing','contacted','accepted','declined'] as $status)<option value="{{ $status }}" @selected(request('status')===$status)>{{ ucfirst($status) }}</option>@endforeach</select>
        <button class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
        <a href="{{ route('admin.training-applications.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-center text-sm font-semibold text-slate-600">Reset</a>
    </form>
    <div class="overflow-x-auto"><table class="w-full min-w-[760px] text-left text-sm">
        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Applicant</th><th class="px-4 py-3">Contact</th><th class="px-4 py-3">Experience</th><th class="px-4 py-3">Status</th><th class="px-5 py-3">Applied</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
        @forelse($applications as $application)
            <tr class="hover:bg-slate-50"><td class="px-5 py-4"><a href="{{ route('admin.training-applications.show', $application) }}" class="font-semibold text-blue-700 hover:underline">{{ $application->full_name }}</a><span class="mt-1 block font-mono text-xs text-slate-400">{{ $application->reference }}</span></td><td class="px-4 py-4"><p>{{ $application->phone }}</p><p class="text-xs text-slate-500">{{ $application->email }}</p></td><td class="px-4 py-4 text-slate-600">{{ ucfirst(str_replace('-', ' ', $application->experience_level)) }}</td><td class="px-4 py-4"><span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ ucfirst($application->status) }}</span></td><td class="px-5 py-4 text-slate-500">{{ $application->created_at->format('d M Y') }}</td></tr>
        @empty
            <tr><td colspan="5" class="px-5 py-14 text-center"><p class="font-semibold text-slate-800">No applications yet</p><p class="mt-1 text-sm text-slate-500">New microsoldering training applications will appear here.</p></td></tr>
        @endforelse
        </tbody></table></div>
    @if($applications->hasPages())<div class="border-t border-slate-100 px-5 py-4">{{ $applications->links() }}</div>@endif
</div>
@endsection
