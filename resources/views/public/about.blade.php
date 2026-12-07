@extends('layouts.public')

@section('content')
@php
    use App\\Models\\Setting;
    $company = Setting::get('company_name', 'EdyTech');
    $aboutImage = Setting::get('about_image')
        ? asset('storage/'.Setting::get('about_image'))
        : 'https://unsplash.com/photos/K7OUs6y_cm8/download?force=true&w=1400';
    $workshopImage = Setting::get('workshop_image')
        ? asset('storage/'.Setting::get('workshop_image'))
        : 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1100&q=85';
    $trainingImage = Setting::get('training_image')
        ? asset('storage/'.Setting::get('training_image'))
        : 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1100&q=85';
@endphp

<section class="relative overflow-hidden bg-slate-950 text-white">
    <div class="absolute inset-0 opacity-20" style="background-image:linear-gradient(rgba(255,255,255,.12) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.12) 1px,transparent 1px);background-size:44px 44px"></div>
    <div class="relative mx-auto grid max-w-6xl items-center gap-12 px-4 py-20 sm:py-24 lg:grid-cols-2">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.2em] text-blue-300">Who we are</p>
            <h1 class="mt-4 text-4xl font-bold tracking-tight sm:text-5xl lg:text-6xl">Built on precision. Driven by technology.</h1>
            <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">We are {{ $company }} — focused on helping people get more from their devices through thoughtful phone repairs, advanced board-level work and practical technical training.</p>
            <a href="{{ route('booking.create') }}" class="mt-8 inline-flex rounded-full bg-blue-600 px-7 py-3.5 text-sm font-bold text-white transition hover:bg-blue-500">Talk to our team <span class="ml-2">→</span></a>
        </div>
        <div class="relative">
            <div class="absolute -inset-4 rounded-[2rem] bg-blue-500/20 blur-2xl"></div>
            <img src="{{ $aboutImage }}" alt="Phone technician working at a repair bench" class="relative h-[360px] w-full rounded-3xl object-cover shadow-2xl sm:h-[440px]" />
        </div>
    </div>
</section>

<section class="bg-white py-16 sm:py-20">
    <div class="mx-auto grid max-w-6xl gap-12 px-4 lg:grid-cols-[.7fr_1.3fr]">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">Our story</p>
            <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">A passion for understanding how technology works.</h2>
        </div>
        <div class="space-y-5 text-base leading-8 text-slate-600">
            <p>{{ Setting::get('about_description') ?: 'EdyTech was built around a simple idea: every device deserves a careful diagnosis, every customer deserves an honest explanation, and every repair should be approached with skill and responsibility.' }}</p>
            <p>{{ Setting::get('about_story') ?: 'Our work is centred on phone repair, motherboard-level diagnostics and microsoldering. We take an investigative approach to faults — looking beyond the obvious symptoms, understanding what has failed and identifying a sensible repair path. We know that a phone is more than a piece of hardware. It holds conversations, memories, work and everyday connections, so we treat each device with care.' }}</p>
            <p>As our technical focus has grown, so has our interest in sharing knowledge. Through practical microsoldering training, we aim to help learners build sound fundamentals, develop confidence at the workbench and understand the discipline behind professional repair.</p>
            <p>Our story is still being written. What remains constant is our commitment to learning, improving our methods and giving customers and students a professional experience.</p>
        </div>
    </div>
</section>

<section class="bg-slate-50 py-16 sm:py-20">
    <div class="mx-auto max-w-6xl px-4">
        <div class="max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">What guides us</p>
            <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">The standards behind every job.</h2>
            <p class="mt-4 leading-7 text-slate-600">Good technical work is not only about tools. It is also about judgement, communication and a willingness to keep learning.</p>
        </div>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['Precision','We take a careful, methodical approach to diagnosis and repair.'],
                ['Integrity','We communicate clearly about findings, options and limitations.'],
                ['Continuous learning','We keep developing our knowledge as devices and repair methods evolve.'],
                ['Knowledge sharing','We value practical learning and helping others develop technical skills.'],
            ] as [$heading, $copy])
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-lg font-bold text-blue-700">✓</span>
                    <h3 class="mt-5 text-lg font-bold text-slate-900">{{ $heading }}</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ $copy }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-white py-16 sm:py-20">
    <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 lg:grid-cols-2">
        <div class="overflow-hidden rounded-3xl">
            <img src="{{ $workshopImage }}" alt="Electronic circuit board and repair components" class="h-[360px] w-full object-cover" loading="lazy" />
        </div>
        <div>
            <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">Our technical focus</p>
            <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">More than a quick fix.</h2>
            <p class="mt-5 leading-8 text-slate-600">From common phone faults to complex motherboard-level issues, our focus is on understanding the cause of a problem before recommending a way forward. We work across phone diagnostics, component-level troubleshooting and microsoldering-related repairs.</p>
            <p class="mt-4 leading-8 text-slate-600">Every device and fault is different. We explain what we find, discuss realistic options and help customers make informed decisions about their repairs.</p>
            <a href="{{ route('services.index') }}" class="mt-7 inline-flex items-center gap-2 text-sm font-bold text-blue-700 hover:text-blue-900">Explore our services <span>→</span></a>
        </div>
    </div>
</section>

<section class="bg-slate-950 py-16 text-white sm:py-20">
    <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 lg:grid-cols-2">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-300">People make the difference</p>
            <h2 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">A team committed to doing the work properly.</h2>
            <p class="mt-5 leading-8 text-slate-300">Behind every repair and training session is a combination of technical curiosity, patience and attention to detail. Our team approach brings together the key parts of the customer journey — understanding the issue, carrying out the technical work and keeping customers informed.</p>
            <p class="mt-4 leading-8 text-slate-300">We believe a strong repair team never stops learning. Sharing knowledge, reviewing difficult faults and improving practical skills are part of building a dependable technical culture.</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-white/10 bg-white/[.06] p-6">
                <div class="text-2xl">⌕</div>
                <h3 class="mt-4 font-bold">Repair technicians</h3>
                <p class="mt-2 text-sm leading-6 text-slate-300">Focused on device assessment, fault-finding, repair quality and careful handling.</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/[.06] p-6">
                <div class="text-2xl">⌁</div>
                <h3 class="mt-4 font-bold">Training & mentorship</h3>
                <p class="mt-2 text-sm leading-6 text-slate-300">Supporting practical learning, workshop discipline and the development of repair skills.</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/[.06] p-6 sm:col-span-2">
                <div class="text-2xl">✦</div>
                <h3 class="mt-4 font-bold">Customer support</h3>
                <p class="mt-2 text-sm leading-6 text-slate-300">Helping customers understand the process, receive updates and know the next steps.</p>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-16 sm:py-20">
    <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 lg:grid-cols-2">
        <div class="order-2 lg:order-1">
            <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">Developing future skills</p>
            <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Learn by understanding. Improve by doing.</h2>
            <p class="mt-5 leading-8 text-slate-600">EdyTech's microsoldering training is centred on practical knowledge. Learners are introduced to the tools, techniques and careful working habits involved in board-level repair, with an emphasis on understanding the process rather than simply copying steps.</p>
            <p class="mt-4 leading-8 text-slate-600">Our aim is to encourage safe work habits, patience, structured troubleshooting and continuous practice — the foundations that support long-term technical growth.</p>
            <a href="{{ route('contact.create') }}" class="mt-7 inline-flex items-center gap-2 text-sm font-bold text-blue-700 hover:text-blue-900">Ask about training <span>→</span></a>
        </div>
        <div class="order-1 overflow-hidden rounded-3xl lg:order-2">
            <img src="{{ $trainingImage }}" alt="People collaborating and learning together" class="h-[360px] w-full object-cover" loading="lazy" />
        </div>
    </div>
</section>

<section class="bg-blue-50 px-4 py-16 sm:py-20">
    <div class="mx-auto max-w-4xl text-center">
        <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-700">Let's connect</p>
        <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Whether you need a repair or want to build a new skill, let's talk.</h2>
        <p class="mx-auto mt-5 max-w-2xl leading-7 text-slate-600">Get in touch with EdyTech and let us help you take the next step.</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ route('booking.create') }}" class="rounded-full bg-blue-600 px-7 py-3.5 text-sm font-bold text-white hover:bg-blue-700">Book a Repair</a>
            <a href="{{ route('contact.create') }}" class="rounded-full border border-slate-300 bg-white px-7 py-3.5 text-sm font-bold text-slate-800 hover:border-blue-400">Contact Us</a>
        </div>
    </div>
</section>
@endsection
