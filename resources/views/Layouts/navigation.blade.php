@php
    $navLinks = [
        ['label' => 'Home', 'route' => 'welcome'],
        ['label' => 'About', 'route' => 'about'],
        ['label' => 'Projects', 'route' => 'projects_details'],
        ['label' => 'Blog', 'route' => 'blog'],
        ['label' => 'Contact', 'route' => 'contact'],
    ];
@endphp
<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
    <div class="container-page flex h-20 items-center justify-between">
        <a href="{{ route('welcome') }}" class="flex items-center gap-3">
            <!-- <img src="{{ asset('assets/images/img1.jpg') }}" alt="Anesu Gandiwa" class="h-10 w-10 rounded-full object-cover"> -->
            <span class="font-display text-base font-bold tracking-tight text-slate-900">Anesu Gandiwa</span>
        </a>

        <nav class="hidden items-center gap-8 md:flex">
            @foreach ($navLinks as $link)
                <a href="{{ route($link['route']) }}" class="{{ request()->routeIs($link['route']) ? 'nav-link-active' : 'nav-link' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="hidden md:block">
            <a href="{{ route('contact') }}" class="btn-primary">Let's talk</a>
        </div>

        <button id="menu-toggle" type="button" aria-label="Toggle menu" aria-expanded="false" class="flex h-10 w-10 items-center justify-center rounded-md border border-slate-200 md:hidden">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M3 6h18M3 12h18M3 18h18" stroke="#0f172a" stroke-width="2" stroke-linecap="round" />
            </svg>
        </button>
    </div>

    <div id="mobile-menu" class="hidden border-t border-slate-200 bg-white md:hidden">
        <nav class="container-page flex flex-col gap-1 py-4">
            @foreach ($navLinks as $link)
                <a href="{{ route($link['route']) }}" class="rounded-md px-3 py-3 text-sm font-medium {{ request()->routeIs($link['route']) ? 'bg-slate-100 text-slate-900' : 'text-slate-600' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
            <a href="{{ route('contact') }}" class="btn-primary mt-2 justify-center">Let's talk</a>
        </nav>
    </div>
</header>
