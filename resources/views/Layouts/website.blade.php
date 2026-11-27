<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Anesu Gandiwa — Software Engineer')</title>
    <meta name="description" content="@yield('description', 'Anesu Gandiwa is a software engineer based in Harare, Zimbabwe, building web applications with Laravel, Spring Boot, Angular, Vue, and Flutter.')">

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
