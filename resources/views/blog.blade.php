@extends('Layouts.website')

@section('title', 'Blog — Anesu Gandiwa')

@section('body')

    <section class="py-20 md:py-28">
        <div class="container-page">
            <div class="max-w-2xl" data-aos="fade-up">
                <p class="eyebrow">Blog</p>
                <h1 class="section-heading mt-3">Notes &amp; writing</h1>
                <p class="mt-4 text-slate-600">Thoughts on development, tools, and the occasional project write-up.</p>
            </div>

            <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['image' => 'web.jpg', 'category' => 'Web development', 'date' => '03 May 2019', 'title' => 'For your websites development, get in touch with me'],
                    ['image' => 'tools.jpg', 'category' => 'Networking', 'date' => '03 May 2019', 'title' => 'For your network problems, I am here for your solutions'],
                ] as $post)
                    <article class="card overflow-hidden !p-0" data-aos="fade-up" data-aos-delay="{{ $loop->index * 150 }}">
                        <div class="aspect-video overflow-hidden bg-slate-100">
                            <img src="{{ asset('assets/images/' . $post['image']) }}" alt="{{ $post['title'] }}" class="h-full w-full object-cover">
                        </div>
                        <div class="p-6">
                            <div class="flex items-center gap-3 text-xs font-medium text-slate-500">
                                <span>{{ $post['category'] }}</span>
                                <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                                <span>{{ $post['date'] }}</span>
                            </div>
                            <h2 class="mt-3 text-lg font-semibold leading-snug text-slate-900">{{ $post['title'] }}</h2>
                            <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-brand">
                                Read more
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7 17L17 7M7 7h10v10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

@endsection
