<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal resmi BPBD Kabupaten Jember — informasi bencana, kesiapsiagaan, dan layanan publik penanggulangan bencana daerah.">
    <meta name="theme-color" content="#1e293b">

    <title>@yield('title', 'BPBD Kabupaten Jember — Portal Resmi')</title>

    @vite(['resources/css/public.css', 'resources/js/public.js'])

    {{-- Google Fonts preconnect --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    @stack('head')
</head>
<body class="public-site" data-back-home-url="{{ route('public.nyobak') }}">

    @include('public.navigation.navbar')

    <main id="ps-main">
        @yield('content')
    </main>

    @include('public.navigation.footer')

    @stack('scripts')
</body>
</html>
