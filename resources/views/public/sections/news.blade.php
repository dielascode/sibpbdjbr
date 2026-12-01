@php
    // 4 berita terbit terbaru: 1 kartu besar + 3 kartu samping
    $beritaTerbaru = \App\Models\News::with(['category', 'files'])
        ->latestPublished()
        ->limit(4)
        ->get()
        ->map->toCard()
        ->all();

    $utama = $beritaTerbaru[0] ?? null;
    $samping = array_slice($beritaTerbaru, 1);
    $fallback = "this.onerror=null;this.style.opacity=0;";
@endphp

<section class="ps-news" id="berita" aria-labelledby="ps-news-title">
    <div class="ps-container">

        {{-- Header row --}}
        <div class="ps-news-header">
            <div class="ps-reveal">
                <span class="ps-section-eyebrow">Informasi Terbaru</span>
                <h2 class="ps-section-title" id="ps-news-title">Berita Terkini</h2>
                <div class="ps-section-underline"></div>
            </div>
            <div class="ps-reveal">
                <a href="{{ route('berita.index') }}" class="ps-see-all-link">
                    Lihat Semua Berita
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>

        @if ($utama)
        <div class="ps-news-grid">

            {{-- Featured article: berita terbaru --}}
            <div class="ps-reveal">
                <a href="{{ $utama['url'] }}" class="ps-news-featured">
                    <div class="ps-news-featured-img">
                        <img src="{{ asset($utama['gambar']) }}" alt="{{ $utama['judul'] }}" onerror="{{ $fallback }}">
                        <span class="ps-news-featured-cat-badge">{{ $utama['kategori'] }}</span>
                    </div>
                    <div class="ps-news-featured-body">
                        <p class="ps-news-date">{{ $utama['tanggal_singkat'] ?? $utama['tanggal'] }}</p>
                        <h3 class="ps-news-featured-title">{{ $utama['judul'] }}</h3>
                        <p class="ps-news-featured-excerpt">{{ $utama['ringkasan'] }}</p>
                        <span class="ps-news-read-link">
                            Baca Selengkapnya
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </span>
                    </div>
                </a>
            </div>

            {{-- Secondary articles --}}
            <div class="ps-news-secondary">
                @foreach ($samping as $i => $b)
                <div class="ps-reveal" data-delay="{{ ($i + 1) * 80 }}">
                    <a href="{{ $b['url'] }}" class="ps-news-card">
                        <div class="ps-news-card-img">
                            <img src="{{ asset($b['gambar']) }}" alt="{{ $b['judul'] }}" loading="lazy" onerror="{{ $fallback }}">
                        </div>
                        <div class="ps-news-card-body">
                            <div class="ps-news-card-meta">
                                <span class="ps-news-cat">{{ $b['kategori'] }}</span>
                                <span class="ps-news-card-date">{{ $b['tanggal_singkat'] ?? $b['tanggal'] }}</span>
                            </div>
                            <p class="ps-news-card-title">{{ $b['judul'] }}</p>
                            <span class="ps-news-card-link">
                                Baca
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                                </svg>
                            </span>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @else
            <p class="ps-section-eyebrow">Belum ada berita yang diterbitkan.</p>
        @endif

    </div>
</section>