@extends('Layouts.website')

@section('title', 'About — Anesu Gandiwa')
@section('description', 'About Anesu Gandiwa: software engineer from Harare, Zimbabwe. Experience, education and skills in web development, mobile apps and chatbots.')

@section('body')

    {{-- Intro --}}
    <section class="border-b border-slate-200 bg-white">
        <div class="container-page grid gap-12 py-20 md:grid-cols-2 md:py-28">
            <div class="relative" data-aos="fade-right">
                <div class="absolute -inset-6 -z-10 rounded-[3rem] bg-brand/90 [clip-path:ellipse(60%_55%_at_40%_45%)]"></div>
                <div class="relative flex aspect-[4/5] items-center justify-center overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-slate-100">
                    <picture class="h-full w-full">
                        <source srcset="{{ asset('assets/images/me.webp') }}" type="image/webp">
                        <img src="{{ asset('assets/images/me.jpeg') }}" alt="Anesu Gandiwa, software engineer based in Harare, Zimbabwe" width="720" height="960" fetchpriority="high" decoding="async" class="h-full w-full object-cover">
                    </picture>
                </div>
                <div class="absolute -bottom-6 -right-6 rounded-xl bg-white/80 p-5 shadow-lg ring-1 ring-white/60 backdrop-blur-md" data-aos="fade-up" data-aos-delay="400">
                    <p class="font-display text-3xl font-bold text-slate-900">3+</p>
                    <p class="mt-1 text-sm text-slate-500">Years of<br>experience</p>
                </div>
            </div>
            <div data-aos="fade-left">
                <p class="eyebrow">About me</p>
                <h1 class="mt-3 font-display text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">Anesu Gandiwa</h1>
                <p class="mt-2 text-lg font-medium text-slate-500">Software Engineer</p>

                <p class="mt-6 leading-7 text-slate-600">
                    A software engineer with over three years in the game, proud of the work I've shipped and
                    ready to take on the next challenge.
                </p>
                <p class="mt-4 leading-7 text-slate-600">
                    I'm a dynamic and flexible individual who thrives in any situation, no matter how
                    challenging. I'm self-motivated, comfortable working in a totally unsupervised
                    environment, and I still produce state-of-the-art results. As a collaborative team
                    player, I consistently go above and beyond to ensure the delivery of meticulously
                    planned and thought-out solutions.
                </p>

                <dl class="mt-8 grid grid-cols-2 gap-x-6 gap-y-4 border-t border-slate-200 pt-8 text-sm">
                    <div>
                        <dt class="text-slate-500">Nationality</dt>
                        <dd class="mt-1 font-medium text-slate-900">Zimbabwean</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Based in</dt>
                        <dd class="mt-1 font-medium text-slate-900">Harare, Zimbabwe</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Experience</dt>
                        <dd class="mt-1 font-medium text-slate-900">3+ years</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Availability</dt>
                        <dd class="mt-1 font-medium text-slate-900">Open to freelance</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Email</dt>
                        <dd class="mt-1 font-medium text-slate-900">
                            <a href="mailto:anesugandiwa9@gmail.com" class="hover:text-brand">anesugandiwa9@gmail.com</a>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Phone</dt>
                        <dd class="mt-1 font-medium text-slate-900">
                            <a href="tel:+263712895388" class="hover:text-brand">+263 712 895 388</a>
                        </dd>
                    </div>
                </dl>

                <a href="{{ route('contact') }}" class="btn-primary mt-8">Get in touch</a>
            </div>
        </div>
    </section>

    {{-- Resume tabs --}}
    <section class="bg-brand-light/60 py-20 md:py-28">
        <div class="container-page" data-tabs>
            <div class="max-w-2xl" data-aos="fade-up">
                <p class="eyebrow">Resume</p>
                <h2 class="section-heading mt-3">Experience, education, certifications &amp; skills</h2>
            </div>

            <div class="mt-10 flex flex-wrap gap-2" data-aos="fade-up" data-aos-delay="150">
                <button type="button" data-tab-target="experience_tab" class="tab-btn is-active rounded-md px-5 py-2.5 text-sm font-semibold transition-colors">Experience</button>
                <button type="button" data-tab-target="education_tab" class="tab-btn rounded-md px-5 py-2.5 text-sm font-semibold transition-colors">Education</button>
                <button type="button" data-tab-target="certifications_tab" class="tab-btn rounded-md px-5 py-2.5 text-sm font-semibold transition-colors">Certifications</button>
                <button type="button" data-tab-target="skills_tab" class="tab-btn rounded-md px-5 py-2.5 text-sm font-semibold transition-colors">Skills</button>
            </div>

            <div class="mt-10" data-aos="fade-up" data-aos-delay="250">
                <div id="experience_tab" data-tab-panel>
                    @include('partials.resume-experience')
                </div>

                <div id="education_tab" data-tab-panel class="hidden">
                    @include('partials.resume-education')
                </div>

                <div id="certifications_tab" data-tab-panel class="hidden">
                    @include('partials.resume-certifications')
                </div>

                <div id="skills_tab" data-tab-panel class="hidden">
                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ([
                            ['Backend', ['Laravel', 'PHP', 'Spring Boot', 'Python']],
                            ['Frontend', ['Vue.js', 'Angular', 'JavaScript']],
                            ['Mobile', ['Flutter']],
                            ['Data', ['MySQL']],
                        ] as [$group, $skills])
                            <div class="card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                                <h3 class="font-semibold text-slate-900">{{ $group }}</h3>
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @foreach ($skills as $skill)
                                        <span class="rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-600">{{ $skill }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-slate-900">
        <div class="container-page flex flex-col items-center gap-6 py-20 text-center md:py-24" data-aos="fade-up">
            <h2 class="font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">Looking for a developer?</h2>
            <p class="max-w-xl text-slate-400">I'm currently available for freelance work and new opportunities.</p>
            <a href="{{ route('contact') }}" class="btn-primary bg-brand hover:bg-brand-dark">Let's talk</a>
        </div>
    </section>

@endsection
