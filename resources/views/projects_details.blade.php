@extends('Layouts.website')

@section('title', 'Projects — Anesu Gandiwa')
@section('description', 'Projects by Anesu Gandiwa: web applications, mobile apps and chatbots built with Laravel, Spring Boot, Angular, Vue and Flutter.')

@section('body')

    <section class="py-20 md:py-28">
        <div class="container-page">
            <div class="flex flex-wrap items-end justify-between gap-6" data-aos="fade-up">
                <div class="max-w-2xl">
                    <p class="eyebrow">Portfolio</p>
                    <h1 class="section-heading mt-3">My recent work</h1>
                </div>
                <a href="https://github.com/Anesugandiwa" target="_blank" rel="noopener" class="btn-secondary">
                    View GitHub
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7 17L17 7M7 7h10v10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            </div>

            @if($projects->isNotEmpty())
                <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($projects as $project)
                        <article class="card overflow-hidden !p-0" data-aos="fade-up" data-aos-delay="{{ $loop->index * 150 }}">
                            <div class="aspect-video overflow-hidden bg-slate-100">
                                @if($project->image)
                                    <img src="{{ Storage::url($project->image) }}" alt="{{ $project->name_of_project }}" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center bg-brand">
                                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-white/80">
                                            <path d="M9.5 8L6 12l3.5 4M14.5 8L18 12l-3.5 4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="p-6">
                                <h2 class="text-lg font-semibold text-slate-900">{{ $project->name_of_project }}</h2>
                                @if($project->description)
                                    <p class="mt-2 line-clamp-3 text-sm leading-6 text-slate-600">{{ $project->description }}</p>
                                @endif
                                @if($project->technologies_used)
                                    <div class="mt-4 flex flex-wrap gap-2">
                                        @foreach (explode(',', $project->technologies_used) as $tech)
                                            <span class="rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-600">{{ trim($tech) }}</span>
                                        @endforeach
                                    </div>
                                @endif
                                @if($project->project_url)
                                    <div class="mt-5 flex items-center gap-4 border-t border-slate-100 pt-5 text-sm font-semibold">
                                        <a href="{{ $project->project_url }}" target="_blank" rel="noopener" class="text-brand hover:text-brand-dark">Live site</a>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-12 rounded-xl border border-dashed border-slate-300 p-16 text-center">
                    <p class="text-slate-500">Project case studies are on the way — check back soon.</p>
                </div>
            @endif
        </div>
    </section>

@endsection
