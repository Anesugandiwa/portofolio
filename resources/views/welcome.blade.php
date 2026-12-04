@extends('Layouts.website')

@section('title', 'Anesu Gandiwa — Software Engineer')
@section('description', 'Anesu Gandiwa is a software engineer in Harare, Zimbabwe. Explore his portfolio of web, mobile and chatbot projects built with Laravel, Spring Boot, Angular, Vue and Flutter.')

@section('body')

    {{-- Hero --}}
    <section class="border-b border-slate-200 bg-white">
        <div class="container-page grid items-center gap-12 py-20 md:grid-cols-2 md:py-28">
            <div data-aos="fade-right">
                <p class="eyebrow">Software Engineer · Harare, Zimbabwe</p>
                <h1 class="mt-4 font-display text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
                    Anesu Gandiwa
                </h1>
                <p class="mt-6 max-w-lg text-lg leading-8 text-slate-600">
                    I am a versatile Software Engineer specializing in mobile application development, 
                    website development, and chatbot solutions. With a passion for creating innovative and user-friendly digital experiences, 
                    I thrive at the intersection of design and technology. My expertise includes building scalable applications, dynamic websites, 
                    and intelligent chatbots that empower businesses and enhance user engagement. Always eager to learn and adopt emerging technologies, 
                    I aim to deliver impactful solutions tailored to client needs.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('contact') }}" class="btn-primary">Get in touch</a>
                    <a href="{{ route('projects_details') }}" class="btn-secondary">View my work</a>
                </div>
                <div class="mt-10 flex items-center gap-5">
                    <a href="https://www.linkedin.com/feed/in/anesu-gandiwa" target="_blank" rel="noopener" aria-label="LinkedIn" class="text-slate-400 transition-colors hover:text-slate-900">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6.94 5C6.94 5.53 6.73 6.04 6.35 6.41C5.98 6.79 5.47 7 4.94 7C4.41 7 3.9 6.79 3.53 6.41C3.15 6.04 2.94 5.53 2.94 5C2.94 4.47 3.15 3.96 3.53 3.58C3.9 3.21 4.41 3 4.94 3C5.47 3 5.98 3.21 6.35 3.58C6.73 3.96 6.94 4.47 6.94 5ZM7 8.48H3V21H7V8.48ZM13.32 8.48H9.34V21H13.28V14.43C13.28 10.77 18.05 10.43 18.05 14.43V21H22V13.07C22 6.9 14.94 7.13 13.28 10.16L13.32 8.48Z" fill="currentColor" />
                        </svg>
                    </a>
                    <a href="https://github.com/Anesugandiwa" target="_blank" rel="noopener" aria-label="GitHub" class="text-slate-400 transition-colors hover:text-slate-900">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2C6.48 2 2 6.48 2 12C2 16.42 4.87 20.17 8.84 21.49C9.34 21.58 9.52 21.27 9.52 21.01C9.52 20.77 9.51 19.99 9.51 19.15C7 19.61 6.35 18.54 6.15 17.97C6.03 17.68 5.55 16.8 5.13 16.56C4.78 16.37 4.28 15.91 5.12 15.9C5.9 15.89 6.46 16.62 6.65 16.92C7.55 18.43 8.99 18.01 9.56 17.75C9.65 17.1 9.91 16.66 10.2 16.41C7.97 16.16 5.65 15.3 5.65 11.47C5.65 10.39 6.03 9.49 6.68 8.79C6.57 8.54 6.23 7.51 6.78 6.14C6.78 6.14 7.61 5.87 9.52 7.16C10.34 6.93 11.19 6.82 12.02 6.82C12.86 6.82 13.71 6.93 14.52 7.16C16.44 5.86 17.28 6.14 17.28 6.14C17.83 7.51 17.48 8.54 17.38 8.79C18.01 9.49 18.4 10.38 18.4 11.47C18.4 15.31 16.06 16.16 13.84 16.41C14.2 16.72 14.51 17.32 14.51 18.26C14.51 19.6 14.5 20.68 14.5 21.01C14.5 21.28 14.69 21.59 15.19 21.49C19.16 20.16 22 16.41 22 12C22 6.48 17.52 2 12 2Z" fill="currentColor" />
                        </svg>
                    </a>
                </div>
            </div>
            <div class="relative mx-auto w-full max-w-sm md:max-w-none" data-aos="fade-left" data-aos-delay="200">
                <div class="absolute -inset-6 -z-10 rounded-[3rem] bg-brand/90 [clip-path:ellipse(60%_55%_at_60%_45%)]"></div>
                <div class="relative flex aspect-[4/5] items-center justify-center overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-slate-100">
                    <picture class="h-full w-full">
                        <source srcset="{{ asset('assets/images/me.webp') }}" type="image/webp">
                        <img src="{{ asset('assets/images/me.jpeg') }}" alt="Anesu Gandiwa, software engineer based in Harare, Zimbabwe" width="720" height="960" fetchpriority="high" decoding="async" class="h-full w-full object-cover">
                    </picture>
                </div>
                <div class="absolute -bottom-6 -left-6 rounded-xl bg-white/80 p-5 shadow-lg ring-1 ring-white/60 backdrop-blur-md" data-aos="fade-up" data-aos-delay="500">
                    <p class="font-display text-3xl font-bold text-slate-900">3+</p>
                    <p class="mt-1 text-sm text-slate-500">Years of<br>experience</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="border-b border-slate-200 bg-brand-light/60">
        <div class="container-page grid grid-cols-2 gap-8 py-12 sm:grid-cols-4">
            @foreach ([['3+', 'Years experience'], ['4', 'Featured projects'], ['6', 'Core technologies'], ['Zimbabwe', 'Based in Harare']] as [$value, $label])
                <div class="text-center" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <p class="font-display text-2xl font-bold text-slate-900 sm:text-3xl">{{ $value }}</p>
                    <p class="mt-1 text-sm text-slate-500">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Services --}}
    <section class="py-20 md:py-28">
        <div class="container-page">
            <div class="max-w-2xl" data-aos="fade-up">
                <p class="eyebrow">What I do</p>
                <h2 class="section-heading mt-3">Services &amp; skills</h2>
                <p class="mt-4 text-slate-600">A snapshot of what I work on day to day.</p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach ([
                    ['Full-stack web development', 'Building web applications end to end with Laravel, Spring Boot, Vue.js and Angular.'],
                    ['Mobile app development', 'Building cross-platform mobile apps with Flutter.'],
                    ['Bank integrations', 'Connecting multiple bank accounts into one platform for balances, statements and payments.'],
                ] as [$title, $desc])
                    <div class="card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-brand-light text-brand">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <h3 class="mt-5 text-lg font-semibold text-slate-900">{!! $title !!}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- About teaser --}}
    <section class="border-y border-slate-200 bg-slate-50 py-20 md:py-28">
        <div class="container-page grid items-center gap-12 md:grid-cols-2">
            <div class="grid aspect-[4/5] grid-cols-2 gap-4" data-aos="fade-right">
                @foreach ([['3+', 'Years experience'], ['4', 'Featured projects'], ['6', 'Core technologies'], ['100%', 'Committed to quality']] as [$value, $label])
                    <div class="flex flex-col items-center justify-center rounded-2xl bg-white/70 p-6 text-center shadow-sm ring-1 ring-white/50 backdrop-blur-md">
                        <p class="font-display text-4xl font-bold text-brand">{{ $value }}</p>
                        <p class="mt-2 text-sm text-slate-500">{{ $label }}</p>
                    </div>
                @endforeach
            </div>
            <div data-aos="fade-left">
                <p class="eyebrow">About me</p>
                <h2 class="section-heading mt-3">A software engineer who ships</h2>
                <p class="mt-6 leading-7 text-slate-600">
                    I'm a dynamic and flexible engineer who thrives under pressure. I'm self-motivated,
                    comfortable working without close supervision, and consistently go above and beyond
                    to deliver meticulously planned, thought-out solutions.
                </p>
                <div class="mt-6 flex flex-wrap gap-2">
                    @foreach (['Laravel', 'Spring Boot', 'Vue.js', 'Angular', 'Flutter', 'MySQL'] as $tech)
                        <span class="rounded-full border border-slate-300 bg-white px-3 py-1 text-xs font-medium text-slate-700">{{ $tech }}</span>
                    @endforeach
                </div>
                <a href="{{ route('about') }}" class="btn-secondary mt-8">
                    More about me
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7 17L17 7M7 7h10v10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    {{-- Resume --}}
    <section class="bg-brand-light/60 py-20 md:py-28">
        <div class="container-page" data-tabs>
            <div class="max-w-2xl" data-aos="fade-up">
                <p class="eyebrow">Resume</p>
                <h2 class="section-heading mt-3">Experience &amp; education</h2>
            </div>

            <div class="mt-10 flex flex-wrap gap-2" data-aos="fade-up" data-aos-delay="150">
                <button type="button" data-tab-target="home_experience_tab" class="tab-btn is-active rounded-md px-5 py-2.5 text-sm font-semibold transition-colors">Experience</button>
                <button type="button" data-tab-target="home_education_tab" class="tab-btn rounded-md px-5 py-2.5 text-sm font-semibold transition-colors">Education</button>
            </div>

            <div class="mt-10" data-aos="fade-up" data-aos-delay="250">
                <div id="home_experience_tab" data-tab-panel>
                    @include('partials.resume-experience')
                </div>

                <div id="home_education_tab" data-tab-panel class="hidden">
                    @include('partials.resume-education')
                </div>
            </div>
        </div>
    </section>

    {{-- Featured work --}}
    <section class="py-20 md:py-28">
        <div class="container-page">
            <div class="flex flex-wrap items-end justify-between gap-6" data-aos="fade-up">
                <div class="max-w-2xl">
                    <p class="eyebrow">Selected work</p>
                    <h2 class="section-heading mt-3">Featured projects</h2>
                </div>
                <a href="{{ route('projects_details') }}" class="btn-secondary">View all projects</a>
            </div>

            @if(($featuredProjects ?? collect())->isNotEmpty())
                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($featuredProjects as $project)
                        <a href="{{ $project->project_url ?: '#' }}" target="_blank" rel="noopener" class="card block overflow-hidden !p-0" data-aos="fade-up" data-aos-delay="{{ $loop->index * 150 }}">
                            <div class="aspect-video overflow-hidden bg-slate-100">
                                @if($project->image)
                                    <img src="{{ Storage::url($project->image) }}" alt="{{ $project->name_of_project }}" class="h-full w-full object-cover transition-transform duration-500 hover:scale-105">
                                @else
                                    <div class="flex h-full w-full items-center justify-center bg-brand">
                                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-white/80">
                                            <path d="M9.5 8L6 12l3.5 4M14.5 8L18 12l-3.5 4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-slate-900">{{ $project->name_of_project }}</h3>
                                @if($project->description)
                                    <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-600">{{ $project->description }}</p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="mt-12 rounded-xl border border-dashed border-slate-300 p-12 text-center" data-aos="fade-up">
                    <p class="text-slate-500">Project case studies are on the way — check back soon.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-slate-900">
        <div class="container-page flex flex-col items-center gap-6 py-20 text-center md:py-24" data-aos="fade-up">
            <h2 class="font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">Let's build something together</h2>
            <p class="max-w-xl text-slate-400">
                Have a project in mind or need an extra pair of hands on your team? I'd love to hear about it.
            </p>
            <a href="{{ route('contact') }}" class="btn-primary bg-brand hover:bg-brand-dark">Start a conversation</a>
        </div>
    </section>

@endsection
