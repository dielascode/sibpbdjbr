<section class="ps-hero" aria-label="Hero BPBD Jember">

    {{-- Background image + overlays --}}
    <div class="ps-hero-bg" aria-hidden="true">
        <img src="{{ asset('assets/home-hero.jpg') }}" alt="" width="1920" height="1280"
            fetchpriority="high" loading="eager" decoding="async">
        <div class="ps-hero-overlay"></div>
        <div class="ps-hero-overlay-side"></div>
    </div>

    {{-- Content --}}
    <div class="ps-hero-content">
        <div class="ps-container" style="width:100%">
            <div class="ps-hero-content-inner">

                <h1 class="ps-hero-title hero-a1">
                    Siaga Bencana, <span>Lindungi</span> Jember
                </h1>

                <p class="ps-hero-desc hero-a2">
                    Portal informasi resmi BPBD Kabupaten Jember untuk peringatan dini, pelaporan kejadian bencana,
                    akses layanan publik, dan edukasi mitigasi yang mudah dipahami masyarakat.
                </p>

                <div class="ps-hero-ctas hero-a3">
                    <a href="{{ route('public.informasi') }}" class="ps-btn-primary">
                        Pelajari Mitigasi Bencana
                        <svg class="ps-btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                    <a href="{{ route('berita.index') }}" class="ps-btn-ghost">
                        Lihat Berita Terkini
                        <svg class="ps-btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

            </div>
        </div>
    </div>

</section>
