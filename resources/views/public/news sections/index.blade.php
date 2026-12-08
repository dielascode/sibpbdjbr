@extends('public.layout')

@section('title', 'SI-BPBD Kabupaten Jember - Berita')

@section('content')
    @php
        $fallback = "this.onerror=null;this.style.opacity=0;";
    @endphp

    {{-- Hero slider: 4 berita terbit terbaru dari database. Atur kecepatan di data-interval (milidetik) --}}
    @if (count($heroList))
    <section class="berita-hero" data-interval="5000" aria-roledescription="carousel" aria-label="Berita utama">
        @foreach ($heroList as $i => $b)
            <article class="berita-hero__slide {{ $i === 0 ? 'active' : '' }}" aria-hidden="{{ $i === 0 ? 'false' : 'true' }}">
                <img class="berita-hero__img" src="{{ asset($b['gambar']) }}" alt=""
                    loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
                    fetchpriority="{{ $i === 0 ? 'high' : 'low' }}"
                    decoding="async" onerror="{{ $fallback }}">
                <div class="berita-hero__content">
                    <div class="ps-container">
                        <div class="berita-hero__text">
                            <div class="berita-hero__meta">
                                <span class="berita-hero__badge">{{ $b['kategori'] }}</span>
                                <span class="berita-hero__date">{{ $b['tanggal'] }}</span>
                            </div>
                            <h2 class="berita-hero__title">{{ $b['judul'] }}</h2>
                            <a class="ps-btn-primary" href="{{ route('berita.show', $b['slug']) }}">Baca Selengkapnya &rsaquo;</a>
                        </div>
                    </div>
                </div>
            </article>
        @endforeach

        <button class="berita-hero__arrow berita-hero__arrow--prev" type="button" aria-label="Berita sebelumnya">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
        </button>
        <button class="berita-hero__arrow berita-hero__arrow--next" type="button" aria-label="Berita berikutnya">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
        </button>

        <div class="berita-hero__dots">
            @foreach ($heroList as $i => $b)
                <button type="button" class="berita-hero__dot {{ $i === 0 ? 'active' : '' }}" aria-label="Berita {{ $i + 1 }}"></button>
            @endforeach
        </div>
    </section>
    @endif

    <div class="berita-page">
        @include('public.news sections.section', ['halamanBerita' => true, 'newsList' => $newsList])
    </div>
@endsection

@push('scripts')
<script>
(function () {
    var hero = document.querySelector('.berita-hero');
    if (!hero) return;
    var slides = [].slice.call(hero.querySelectorAll('.berita-hero__slide'));
    var dots = [].slice.call(hero.querySelectorAll('.berita-hero__dot'));
    var interval = parseInt(hero.getAttribute('data-interval'), 10) || 5000;
    var current = 0, timer = null;

    function show(n) {
        current = (n + slides.length) % slides.length;
        slides.forEach(function (s, k) {
            s.classList.toggle('active', k === current);
            s.setAttribute('aria-hidden', k === current ? 'false' : 'true');
        });
        dots.forEach(function (d, k) { d.classList.toggle('active', k === current); });
    }
    function stop() { clearInterval(timer); }
    function start() {
        stop();
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        timer = setInterval(function () { show(current + 1); }, interval);
    }

    dots.forEach(function (d, k) { d.addEventListener('click', function () { show(k); start(); }); });
    hero.querySelector('.berita-hero__arrow--prev').addEventListener('click', function () { show(current - 1); start(); });
    hero.querySelector('.berita-hero__arrow--next').addEventListener('click', function () { show(current + 1); start(); });
    hero.addEventListener('mouseenter', stop);
    hero.addEventListener('mouseleave', start);
    hero.addEventListener('focusin', stop);
    hero.addEventListener('focusout', start);
    start();
})();
</script>
@endpush