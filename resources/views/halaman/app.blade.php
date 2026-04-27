<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alamku — @yield('title', 'Jelajahi Alam Nusantara')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('styles')
</head>
<body>

    @if(!Request::is('/') && !Request::is('login'))
        @include('components.navbar')
    @endif

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    @yield('scripts')
</body>
</html>