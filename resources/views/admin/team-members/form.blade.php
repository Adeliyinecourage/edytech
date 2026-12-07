@extends('layouts.admin', ['pageTitle' => $member->exists ? 'Edit Team Member' : 'Add Team Member'])

@section('content')
<div class="mb-6"><a href="{{ route('admin.team-members.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">← Back to team members</a><h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">{{ $member->exists ? 'Edit team member' : 'Add a team member' }}</h1><p class="mt-1 text-sm text-slate-500">Add an accurate profile. Only published profiles appear on the public About page.</p></div>
<form method="POST" action="{{ $member->exists ? route('admin.team-members.update', $member) : route('admin.team-members.store') }}" enctype="multipart/form-data" class="max-w-3xl space-y-5">
    @csrf
    @if($member->exists) @method('PUT') @endif
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <h2 class="font-semibold text-slate-900">Profile information</h2>
        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <label class="text-sm font-semibold text-slate-700">Full name<input name="name" value="{{ old('name', $member->name) }}" required maxlength="120" class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 font-normal outline-none focus:border-blue-500 focus:bg-white"></label>
            <label class="text-sm font-semibold text-slate-700">Position / role<input name="position" value="{{ old('position', $member->position) }}" required maxlength="120" placeholder="e.g. Lead Microsoldering Technician" class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 font-normal outline-none focus:border-blue-500 focus:bg-white"></label>
            <label class="text-sm font-semibold text-slate-700 sm:col-span-2">Experience / qualification<input name="experience" value="{{ old('experience', $member->experience) }}" maxlength="120" placeholder="e.g. 8 years' repair experience or relevant qualification" class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 font-normal outline-none focus:border-blue-500 focus:bg-white"><span class="mt-1 block text-xs font-normal text-slate-500">Optional. Add only details the team member has confirmed.</span></label>
            <label class="text-sm font-semibold text-slate-700 sm:col-span-2">Short biography<textarea name="bio" rows="5" required maxlength="1200" placeholder="Write a short introduction about their role, skills and professional interests." class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 font-normal outline-none focus:border-blue-500 focus:bg-white">{{ old('bio', $member->bio) }}</textarea></label>
            <div class="sm:col-span-2">
                <label class="block text-sm font-semibold text-slate-700">Profile photo<input type="file" name="photo" accept="image/png,image/jpeg,image/webp" class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-normal"></label>
                @if($member->photo)<div class="mt-3 flex items-center gap-3"><img src="{{ asset('storage/'.$member->photo) }}" alt="Current profile photo" class="h-16 w-16 rounded-xl object-cover"><span class="text-xs text-slate-500">Current photo. Upload another image to replace it.</span></div>@endif
                <p class="mt-1 text-xs text-slate-500">JPG, PNG or WebP, maximum 3 MB. A clear head-and-shoulders photo works best.</p>
            </div>
            <label class="text-sm font-semibold text-slate-700">Display order<input type="number" min="0" max="9999" name="sort_order" value="{{ old('sort_order', $member->sort_order ?? 0) }}" class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 font-normal"></label>
            <label class="flex items-center gap-3 self-end rounded-xl border border-slate-200 p-3 text-sm font-semibold text-slate-700"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $member->is_published ?? true)) class="h-4 w-4 rounded border-slate-300 text-blue-600"> Publish this profile</label>
        </div>
    </section>
    <div class="flex flex-wrap justify-end gap-3"><a href="{{ route('admin.team-members.index') }}" class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancel</a><button class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">{{ $member->exists ? 'Save changes' : 'Add team member' }}</button></div>
</form>
@endsection
