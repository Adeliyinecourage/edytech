@extends('layouts.public')

@section('content')
@php
    use App\Models\Setting;
    $company = Setting::get('company_name', 'EdyTech');
    $aboutImage = Setting::get('about_image')
        ? asset('storage/'.Setting::get('about_image'))
        : 'https://unsplash.com/photos/K7OUs6y_cm8/download?force=true&w=1400';
    $aboutStoryImage = Setting::get('about_story_image')
        ? asset('storage/'.Setting::get('about_story_image'))
        : 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1000&q=85';
    $workshopImage = Setting::get('workshop_image')
        ? asset('storage/'.Setting::get('workshop_image'))
        : 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1100&q=85';
    $trainingImage = Setting::get('training_image')
        ? asset('storage/'.Setting::get('training_image'))
        : 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1100&q=85';

    $timelineText = Setting::get('about_timeline') ?: "Our starting point|A commitment to careful phone repair, clear communication and treating every device with respect.\nGrowing our technical focus|Developing deeper skills in phone diagnostics, motherboard-level troubleshooting and microsoldering.\nSharing knowledge|Extending our work beyond repairs by supporting practical microsoldering learning and technical development.\nLooking ahead|Continuing to improve our methods, invest in knowledge and deliver a professional customer experience.";
    $timeline = [];
    foreach (preg_split('/\\r\\n|\\r|\\n/', (string) $timelineText) as $line) {
        $parts = array_map('trim', explode('|', $line, 2));
        if (count($parts) === 2 && $parts[0] !== '' && $parts[1] !== '') $timeline[] = $parts;
    }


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
            <img src="{{ $aboutStoryImage }}" alt="Technician working with electronic equipment" class="mt-6 h-56 w-full rounded-2xl object-cover shadow-md" loading="lazy">
        </div>
        <div class="space-y-5 text-base leading-8 text-slate-600">
            <p>{{ Setting::get('about_description') ?: 'EdyTech was built around a simple idea: every device deserves a careful diagnosis, every customer deserves an honest explanation, and every repair should be approached with skill and responsibility.' }}</p>
            <p>{{ Setting::get('about_story') ?: 'Our work is centred on phone repair, motherboard-level diagnostics and microsoldering. We take an investigative approach to faults — looking beyond the obvious symptoms, understanding what has failed and identifying a sensible repair path. We know that a phone is more than a piece of hardware. It holds conversations, memories, work and everyday connections, so we treat each device with care.' }}</p>
            <p>As our technical focus has grown, so has our interest in sharing knowledge. Through practical microsoldering training, we aim to help learners build sound fundamentals, develop confidence at the workbench and understand the discipline behind professional repair.</p>
            <p>Our story is still being written. What remains constant is our commitment to learning, improving our methods and giving customers and students a professional experience.</p>
        </div>
    </div>
</section>

@if (count($timeline))
<section class="bg-slate-50 py-16 sm:py-20">
    <div class="mx-auto max-w-5xl px-4">
        <div class="max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">Our journey</p>
            <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">The story behind EdyTech.</h2>
            <p class="mt-4 leading-7 text-slate-600">A look at the key stages that have shaped our work and direction.</p>
        </div>
        <div class="mt-10 space-y-6 border-l-2 border-blue-200 pl-6 sm:pl-8">
            @foreach ($timeline as [$stage, $milestone])
                <article class="relative rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="absolute -left-[2.15rem] top-7 h-4 w-4 rounded-full border-4 border-white bg-blue-600 shadow sm:-left-[2.65rem]"></span>
                    <h3 class="text-lg font-bold text-slate-900">{{ $stage }}</h3>
                    <p class="mt-2 leading-7 text-slate-600">{{ $milestone }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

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

<section class="bg-slate-50 py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">The people behind the work</p>
            <h2 class="mt-3 text-3xl font-bold tracking-tight text-emerald-900 sm:text-4xl">Meet the EdyTech Team</h2>
            <p class="mt-5 text-base leading-8 text-slate-600">{{ Setting::get('team_intro') ?: 'Our team brings together practical repair experience, technical curiosity and a commitment to helping customers and learners move forward with confidence.' }}</p>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-2">
                <span class="rounded-full border border-slate-200 bg-white px-5 py-2 text-sm font-medium text-slate-600">Phone Repair</span>
                <span class="rounded-full bg-emerald-100 px-5 py-2 text-sm font-medium text-emerald-800">Microsoldering</span>
                <span class="rounded-full border border-slate-200 bg-white px-5 py-2 text-sm font-medium text-slate-600">Technical Training</span>
            </div>
        </div>

        @if ($teamMembers->isNotEmpty())
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($teamMembers as $member)
                    <article class="flex h-full flex-col items-center rounded-[2rem] border border-slate-200 bg-white px-6 py-8 text-center shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                        <div class="mb-1 h-52 w-52 flex-none overflow-hidden rounded-[1.6rem] bg-slate-100 shadow-[0_14px_30px_rgba(37,99,235,.14)]">
                            @if ($member->photo)
                                <img src="{{ asset('storage/'.$member->photo) }}" alt="{{ $member->name }}" class="block h-full w-full object-cover object-center" loading="lazy">
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-blue-100 via-slate-50 to-emerald-100 text-6xl font-bold text-blue-800">{{ strtoupper(substr($member->name, 0, 1)) }}</div>
                            @endif
                        </div>
                        <h3 class="mt-7 text-xl font-extrabold uppercase tracking-tight text-slate-900">{{ $member->name }}</h3>
                        <p class="mt-2 text-base font-medium text-slate-600">{{ $member->position }}</p>
                        @if ($member->experience)
                            <p class="mt-3 text-xs font-semibold uppercase tracking-wide text-emerald-700">{{ $member->experience }}</p>
                        @endif
                        <p class="mt-4 text-sm leading-6 text-slate-600">{{ $member->bio }}</p>
                    </article>
                @endforeach
            </div>
        @else
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['Repair & Diagnostics','Device assessment, structured fault-finding and careful repair work.'],
                    ['Motherboard & Microsoldering','Component-level troubleshooting and precision board repair.'],
                    ['Training & Customer Care','Practical learner support and clear communication with customers.'],
                ] as [$role, $description])
                    <article class="rounded-[2rem] border border-slate-200 bg-white p-8 text-center shadow-sm">
                        <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-3xl bg-gradient-to-br from-blue-100 to-emerald-100 text-4xl text-blue-800">✦</div>
                        <h3 class="mt-6 text-lg font-bold text-slate-900">{{ $role }}</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">{{ $description }}</p>
                    </article>
                @endforeach
            </div>
            <p class="mt-5 text-center text-xs text-slate-500">Add and manage individual staff profiles from Admin → Team Members.</p>
        @endif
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
