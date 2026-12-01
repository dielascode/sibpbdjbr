@php
    // Dari controller ($newsList) bila ada; selain itu (mis. di beranda) ambil langsung dari database
    $beritaList = $newsList ?? \App\Models\News::with(['category', 'files'])
        ->latestPublished()
        ->limit(12)
        ->get()
        ->map->toCard()
        ->all();
    $fallback = "this.onerror=null;this.style.opacity=0;";
@endphp

<section class="berita-section" id="berita" aria-labelledby="judul-berita">
    <div class="ps-container">
        <header class="ps-section-header">
            <span class="ps-section-eyebrow">Kabar BPBD Jember</span>
            <h2 class="ps-section-title" id="judul-berita">Berita Terkini</h2>
            <p class="berita-desc">Informasi kegiatan, edukasi, dan kesiapsiagaan untuk Jember yang lebih tangguh.</p>
        </header>

        @if (count($beritaList))
            @unless (isset($halamanBerita))
            <div class="berita-marquee" aria-label="Foto berita terbaru">
                <div class="berita-marquee__track">
                    @foreach (range(1, 2) as $salinan)
                        @foreach ($beritaList as $b)
                            <a href="{{ route('berita.show', $b['slug']) }}"
                               @if ($salinan === 2) aria-hidden="true" tabindex="-1" @endif>
                                <img src="{{ asset($b['gambar']) }}" alt="" loading="lazy" onerror="{{ $fallback }}">
                                <span>{{ $b['judul'] }}</span>
                            </a>
                        @endforeach
                    @endforeach
                </div>
            </div>
            @endunless

            <div class="berita-grid">
                @foreach (array_slice($beritaList, 0, 4) as $b)
                    <a class="berita-card" href="{{ route('berita.show', $b['slug']) }}">
                        <div class="berita-card__img">
                            <img src="{{ asset($b['gambar']) }}" alt="Foto ilustrasi: {{ $b['judul'] }}" loading="lazy" onerror="{{ $fallback }}">
                            <span class="ps-news-featured-cat-badge">{{ $b['kategori'] }}</span>
                        </div>
                        <div class="berita-card__body">
                            <span class="berita-card__date">{{ $b['tanggal'] }}</span>
                            <h3>{{ $b['judul'] }}</h3>
                            <p>{{ $b['ringkasan'] }}</p>
                            <span class="berita-card__more">Selengkapnya &rsaquo;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <p class="berita-desc">Belum ada berita yang diterbitkan.</p>
        @endif

        @unless (isset($halamanBerita))
            <div class="berita-foot">
                <a class="ps-btn-primary" href="{{ route('berita.index') }}">Lihat Semua Berita &rsaquo;</a>
            </div>
        @endunless
    </div>
</section>