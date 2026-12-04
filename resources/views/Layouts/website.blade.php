<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $seoTitle = trim($__env->yieldContent('title', 'Anesu Gandiwa — Software Engineer'));
        $seoDesc = trim($__env->yieldContent('description', 'Anesu Gandiwa is a software engineer based in Harare, Zimbabwe, building web applications with Laravel, Spring Boot, Angular, Vue, and Flutter.'));
        $seoImage = asset('assets/images/me.jpeg');
        $canonical = url()->current();
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDesc }}">
    <meta name="author" content="Anesu Gandiwa">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <link rel="canonical" href="{{ $canonical }}">

    <meta property="og:type" content="{{ request()->routeIs('welcome') ? 'website' : 'article' }}">
    <meta property="og:site_name" content="Anesu Gandiwa">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDesc }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDesc }}">
    <meta name="twitter:image" content="{{ $seoImage }}">

    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Person',
                '@id' => url('/') . '#person',
                'name' => 'Anesu Gandiwa',
                'givenName' => 'Anesu',
                'familyName' => 'Gandiwa',
                'jobTitle' => 'Software Engineer',
                'url' => url('/'),
                'image' => $seoImage,
                'description' => 'Software engineer based in Harare, Zimbabwe, building web and mobile applications with Laravel, Spring Boot, Angular, Vue and Flutter.',
                'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Harare', 'addressCountry' => 'ZW'],
                'knowsAbout' => ['Software Engineering', 'Web Development', 'Mobile App Development', 'Laravel', 'Spring Boot', 'Angular', 'Vue.js', 'Flutter', 'Chatbots'],
                'sameAs' => ['https://github.com/Anesugandiwa', 'https://www.linkedin.com/in/anesu-gandiwa'],
            ],
            [
                '@type' => 'WebSite',
                '@id' => url('/') . '#website',
                'url' => url('/'),
                'name' => 'Anesu Gandiwa — Portfolio',
                'publisher' => ['@id' => url('/') . '#person'],
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>

    <link rel="icon" href="{{ asset('assets/images/favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="flex min-h-screen flex-col">
    @include('Layouts.navigation')

    <main class="flex-1">
        @yield('body')
    </main>

    @include('Layouts.footer')
</body>
</html>
