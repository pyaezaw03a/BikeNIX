<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BikeNix — Motorbike Reviews')</title>
    <meta name="description" content="BikeNix is a motorbike review community where riders post real ownership experiences.">
    <link rel="stylesheet" href="{{ asset('css/bikenix.css') }}">
</head>
<body>
    @include('partials.header')

    @if (session('success'))
        <div class="flash">{{ session('success') }}</div>
    @endif

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <script>
        const toggle = document.querySelector('[data-nav-toggle]');
        const links = document.querySelector('[data-nav-links]');
        if (toggle && links) {
            toggle.addEventListener('click', () => links.classList.toggle('open'));
        }
    </script>
    @stack('scripts')
</body>
</html>
