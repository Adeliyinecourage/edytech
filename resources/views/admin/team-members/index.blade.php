@extends('layouts.admin', ['pageTitle' => 'Team Members'])

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <p class="text-sm text-slate-500">Website content</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Team Members</h1>
        <p class="mt-1 text-sm text-slate-500">Add and manage the people visitors see on the About EdyTech page.</p>
    </div>
    <a href="{{ route('admin.team-members.create') }}" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">+ Add team member</a>
</div>
<div class="mb-5 grid gap-4 sm:grid-cols-2">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Team profiles</p><p class="mt-2 text-3xl font-bold text-slate-900">{{ $members->total() }}</p></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Current page</p><p class="mt-2 text-3xl font-bold text-slate-900">{{ $members->currentPage() }} <span class="text-base font-medium text-slate-400">/ {{ max(1, $members->lastPage()) }}</span></p></div>
</div>
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-100 p-4"><h2 class="font-semibold text-slate-900">All team members</h2><p class="text-xs text-slate-500">Edit a profile, change its visibility or remove it.</p></div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3.5">Member</th><th class="px-4 py-3.5">Position</th><th class="px-4 py-3.5">Experience</th><th class="px-4 py-3.5">Visibility</th><th class="px-5 py-3.5 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($members as $member)
                <tr class="hover:bg-slate-50/70">
                    <td class="px-5 py-4"><div class="flex items-center gap-3">@if($member->photo)<img src="{{ asset('storage/'.$member->photo) }}" alt="" class="h-11 w-11 rounded-xl object-cover">@else<div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 font-bold text-blue-700">{{ strtoupper(substr($member->name,0,1)) }}</div>@endif<div><p class="font-semibold text-slate-900">{{ $member->name }}</p><p class="mt-0.5 max-w-xs text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($member->bio, 65) }}</p></div></div></td>
                    <td class="px-4 py-4 text-slate-600">{{ $member->position }}</td>
                    <td class="px-4 py-4 text-slate-600">{{ $member->experience ?: '—' }}</td>
                    <td class="px-4 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $member->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $member->is_published ? 'Published' : 'Hidden' }}</span></td>
                    <td class="px-5 py-4 text-right whitespace-nowrap"><a href="{{ route('admin.team-members.edit', $member) }}" class="font-semibold text-blue-600 hover:text-blue-800">Edit</a><form method="POST" action="{{ route('admin.team-members.destroy', $member) }}" class="ml-3 inline" onsubmit="return confirm('Remove this team member?')">@csrf @method('DELETE')<button class="font-semibold text-rose-600 hover:text-rose-800">Remove</button></form></td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-14 text-center"><p class="font-semibold text-slate-800">No team members yet</p><p class="mt-1 text-sm text-slate-500">Add the first profile to show your team on the About page.</p></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($members->hasPages())<div class="border-t border-slate-100 px-5 py-4">{{ $members->links() }}</div>@endif
</div>
@endsection
