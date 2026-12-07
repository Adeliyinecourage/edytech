@extends('layouts.public', ['pageTitle' => 'Apply for Microsoldering Training | EdyTech', 'pageDescription' => 'Apply for EdyTech’s three-month, face-to-face microsoldering training programme. All training tools and equipment are provided.'])

@section('content')
<section class="relative overflow-hidden bg-slate-950 text-white">
    <div class="absolute inset-0 opacity-30" style="background:radial-gradient(circle at 80% 20%,#2563eb,transparent 35%),radial-gradient(circle at 10% 90%,#0e7490,transparent 30%)"></div>
    <div class="relative mx-auto max-w-6xl px-5 py-20 sm:px-8 sm:py-24">
        <a href="{{ route('services.index') }}" class="text-sm font-semibold text-blue-200 hover:text-white">← Explore our services</a>
        <p class="mt-8 text-xs font-bold uppercase tracking-[.2em] text-blue-300">EdyTech Training Programme</p>
        <h1 class="mt-4 max-w-3xl text-4xl font-extrabold tracking-tight sm:text-6xl">Build practical microsoldering skills.</h1>
        <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-300">A three-month, face-to-face training programme focused on smartphone motherboard repair and hands-on microsoldering practice.</p>
        <div class="mt-9 flex flex-wrap gap-3">
            <span class="rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold">3 months</span>
            <span class="rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold">Face-to-face</span>
            <span class="rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold">Tools provided</span>
        </div>
    </div>
</section>

<section class="mx-auto grid max-w-6xl gap-12 px-5 py-16 sm:px-8 lg:grid-cols-[.85fr_1.15fr]">
    <div>
        <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">Learn by doing</p>
        <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-950">Everything you need to get started.</h2>
        <p class="mt-5 leading-7 text-slate-600">This is an in-person programme for people interested in learning smartphone motherboard repair and microsoldering. You will take part in guided, practical workshop sessions over three months.</p>
        <div class="mt-8 space-y-5">
            <div class="flex gap-4"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 font-bold text-blue-700">01</span><div><h3 class="font-bold text-slate-900">Three months of training</h3><p class="mt-1 text-sm leading-6 text-slate-600">A structured programme delivered face-to-face.</p></div></div>
            <div class="flex gap-4"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 font-bold text-blue-700">02</span><div><h3 class="font-bold text-slate-900">Practical workshop sessions</h3><p class="mt-1 text-sm leading-6 text-slate-600">Develop skills through guided, hands-on practice.</p></div></div>
            <div class="flex gap-4"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 font-bold text-blue-700">03</span><div><h3 class="font-bold text-slate-900">Tools and equipment provided</h3><p class="mt-1 text-sm leading-6 text-slate-600">You do not need to bring or buy your own tools. EdyTech provides the equipment required for training.</p></div></div>
        </div>
        <div class="mt-8 rounded-2xl border border-blue-100 bg-blue-50 p-5"><p class="font-bold text-blue-950">Ready to take the next step?</p><p class="mt-1 text-sm leading-6 text-blue-900">Complete the application form. Our team will review your details and contact you about the next steps, schedule and fees.</p></div>
    </div>

    <div id="application-form" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/60 sm:p-8">
        <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">Start your application</p>
        <h2 class="mt-2 text-2xl font-bold text-slate-950">Microsoldering training application</h2>
        <p class="mt-2 text-sm leading-6 text-slate-500">Please provide accurate details. Fields marked * are required.</p>
        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800"><p class="font-semibold">Please review the following:</p><ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form method="POST" action="{{ route('training.apply.store') }}" class="mt-7 space-y-5">
            @csrf
            <div><label for="full_name" class="mb-1.5 block text-sm font-semibold text-slate-700">Full name *</label><input id="full_name" name="full_name" value="{{ old('full_name') }}" required autocomplete="name" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">@error('full_name')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">Email address *</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">@error('email')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                <div><label for="phone" class="mb-1.5 block text-sm font-semibold text-slate-700">Phone / WhatsApp *</label><input id="phone" name="phone" value="{{ old('phone') }}" required autocomplete="tel" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">@error('phone')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
            </div>
            <div><label for="location" class="mb-1.5 block text-sm font-semibold text-slate-700">Town / city</label><input id="location" name="location" value="{{ old('location') }}" autocomplete="address-level2" placeholder="e.g. Accra, Tema, Kumasi" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"></div>
            <div><label for="experience_level" class="mb-1.5 block text-sm font-semibold text-slate-700">Your current experience *</label><select id="experience_level" name="experience_level" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"><option value="">Select your experience</option><option value="beginner" @selected(old('experience_level')==='beginner')>Beginner — new to phone repairs</option><option value="some-experience" @selected(old('experience_level')==='some-experience')>Some experience — basic phone repairs</option><option value="working-technician" @selected(old('experience_level')==='working-technician')>Working technician — looking to advance</option></select></div>
            <div><label for="motivation" class="mb-1.5 block text-sm font-semibold text-slate-700">Why do you want to join this programme? *</label><textarea id="motivation" name="motivation" rows="4" required minlength="20" maxlength="3000" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">{{ old('motivation') }}</textarea><p class="mt-1 text-xs text-slate-400">Tell us a little about your goals and what you hope to learn.</p></div>
            <div><label for="availability" class="mb-1.5 block text-sm font-semibold text-slate-700">When are you available to attend?</label><input id="availability" name="availability" value="{{ old('availability') }}" placeholder="e.g. Weekdays, weekends, flexible" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"></div>
            <div class="hidden" aria-hidden="true"><label for="website">Website</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
            <button type="submit" class="w-full rounded-xl bg-blue-600 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">Submit application <span aria-hidden="true">→</span></button>
            <p class="text-center text-xs leading-5 text-slate-400">Submitting this form does not guarantee admission. EdyTech will contact you to discuss the next steps.</p>
        </form>
    </div>
</section>
@endsection
