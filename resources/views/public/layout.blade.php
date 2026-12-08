<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal resmi BPBD Kabupaten Jember — informasi bencana, kesiapsiagaan, dan layanan publik penanggulangan bencana daerah.">
    <meta name="theme-color" content="#1e293b">

    <title>@yield('title', 'BPBD Kabupaten Jember — Portal Resmi')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo/bpbd-jember.png') }}">

    @vite(['resources/css/public.css', 'resources/js/public.js'])

    {{-- Google Fonts preconnect --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    @stack('head')
</head>

<script>
// lepas fokus lebih dulu, sebelum menu mobile menutup (menghilangkan warning aria-hidden)
document.addEventListener('click', function (e) {
    const link = e.target.closest('.js-kontak');
    if (link) link.blur();
}, true);

document.addEventListener('click', function (e) {
    const link = e.target.closest('.js-kontak');
    if (!link) return;

    e.preventDefault();

    const box = document.getElementById('pusdalops');
    if (!box) return;

    box.scrollIntoView({ behavior: 'smooth', block: 'center' });

    box.classList.remove('blink');
    void box.offsetWidth;
    box.classList.add('blink');

    box.addEventListener('animationend', function () {
        box.classList.remove('blink');
    }, { once: true });
});
</script>

<body class="public-site" data-back-home-url="{{ route('public.home') }}">

    @include('public.navigation.navbar')

    <main id="ps-main">
        @yield('content')
    </main>

    @include('public.navigation.footer')

    @stack('scripts')
</body>
</html>
