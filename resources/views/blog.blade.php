@extends('Layouts.website')

@section('title', 'Blog — Anesu Gandiwa')
@section('description', 'Notes and writing by Anesu Gandiwa on software development, tools and project write-ups.')

@section('body')

    <section class="py-20 md:py-28">
        <div class="container-page">
            <div class="max-w-2xl" data-aos="fade-up">
                <p class="eyebrow">Blog</p>
                <h1 class="section-heading mt-3">Notes &amp; writing</h1>
                <p class="mt-4 text-slate-600">Thoughts on development, tools, and the occasional project write-up.</p>
            </div>

            {{--
                Add posts here. Each post: title, category, date, and optionally
                image (file in public/assets/images), excerpt and url.
                The "Read more" link only shows when a url is set.
            --}}
            @php
                $posts = [];
            @endphp

            @if (count($posts))
                <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        <article class="card overflow-hidden !p-0" data-aos="fade-up" data-aos-delay="{{ $loop->index * 150 }}">
                            <div class="aspect-video overflow-hidden bg-slate-100">
                                @if (!empty($post['image']))
                                    <img src="{{ asset('assets/images/' . $post['image']) }}" alt="{{ $post['title'] }}" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center bg-brand">
                                        <span class="font-display text-4xl font-extrabold text-white/80">AG</span>
                                    </div>
                                @endif
                            </div>
                            <div class="p-6">
                                <div class="flex items-center gap-3 text-xs font-medium text-slate-500">
                                    <span>{{ $post['category'] }}</span>
                                    <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                                    <span>{{ $post['date'] }}</span>
                                </div>
                                <h2 class="mt-3 text-lg font-semibold leading-snug text-slate-900">{{ $post['title'] }}</h2>
                                @if (!empty($post['excerpt']))
                                    <p class="mt-2 line-clamp-3 text-sm leading-6 text-slate-600">{{ $post['excerpt'] }}</p>
                                @endif
                                @if (!empty($post['url']))
                                    <a href="{{ $post['url'] }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-brand">
                                        Read more
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M7 17L17 7M7 7h10v10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-12 rounded-xl border border-dashed border-slate-300 p-12 text-center" data-aos="fade-up">
                    <h2 class="text-lg font-semibold text-slate-900">First posts are on the way</h2>
                    <p class="mx-auto mt-2 max-w-md text-slate-500">
                        I'm writing about building full-stack apps, mobile development and bank integrations. In the meantime, take a look at what I've built.
                    </p>
                    <a href="{{ route('projects_details') }}" class="btn-primary mt-6">View my projects</a>
                </div>
            @endif
        </div>
    </section>

@endsection
