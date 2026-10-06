<section class="ps-news" aria-labelledby="ps-news-title">
    <div class="ps-container">

        {{-- Header row --}}
        <div class="ps-news-header">
            <div class="ps-reveal">
                <span class="ps-section-eyebrow">Informasi Terbaru</span>
                <h2 class="ps-section-title" id="ps-news-title">Berita Terkini</h2>
                <div class="ps-section-underline"></div>
            </div>
            <div class="ps-reveal">
                <a href="#" class="ps-see-all-link">
                    Lihat Semua Berita
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>

        <div class="ps-news-grid">

            {{-- Featured article --}}
            <div class="ps-reveal">
                <a href="#" class="ps-news-featured">
                    <div class="ps-news-featured-img">
                        <img src="{{ asset('assets/b5df5.png') }}" alt="BPBD Jember Gelar Simulasi Evakuasi Mandiri Tsunami di Pantai Payangan">
                        <span class="ps-news-featured-cat-badge">Mitigasi</span>
                    </div>
                    <div class="ps-news-featured-body">
                        <p class="ps-news-date">12 Okt 2024</p>
                        <h3 class="ps-news-featured-title">
                            BPBD Jember Gelar Simulasi Evakuasi Mandiri Tsunami di Pantai Payangan
                        </h3>
                        <p class="ps-news-featured-excerpt">
                            Ratusan warga pesisir mengikuti simulasi evakuasi mandiri untuk meningkatkan
                            kesiapsiagaan menghadapi potensi tsunami di kawasan selatan Jember.
                        </p>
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

                <div class="ps-reveal" data-delay="80">
                    <a href="#" class="ps-news-card">
                        <div class="ps-news-card-img">
                            <img src="{{ asset('assets/ab64d.png') }}" alt="Bantuan Logistik Air Bersih">
                        </div>
                        <div class="ps-news-card-body">
                            <div class="ps-news-card-meta">
                                <span class="ps-news-cat">Bencana Alam</span>
                                <span class="ps-news-card-date">08 Okt 2024</span>
                            </div>
                            <p class="ps-news-card-title">
                                Pemberian Bantuan Logistik Air Bersih untuk Wilayah Terdampak Kekeringan di Jember
                            </p>
                            <span class="ps-news-card-link">
                                Baca
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                                </svg>
                            </span>
                        </div>
                    </a>
                </div>

                <div class="ps-reveal" data-delay="160">
                    <a href="#" class="ps-news-card">
                        <div class="ps-news-card-img">
                            <img src="{{ asset('assets/52241.png') }}" alt="Pelatihan Destana">
                        </div>
                        <div class="ps-news-card-body">
                            <div class="ps-news-card-meta">
                                <span class="ps-news-cat">Pelatihan</span>
                                <span class="ps-news-card-date">03 Okt 2024</span>
                            </div>
                            <p class="ps-news-card-title">
                                Pelatihan Destana (Desa Tangguh Bencana) Desa Wonoasri Kecamatan Tempurejo
                            </p>
                            <span class="ps-news-card-link">
                                Baca
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                                </svg>
                            </span>
                        </div>
                    </a>
                </div>

                <div class="ps-reveal" data-delay="240">
                    <a href="#" class="ps-news-card">
                        <div class="ps-news-card-img">
                            <img src="{{ asset('assets/b5df5.png') }}" alt="Rambu Jalur Evakuasi">
                        </div>
                        <div class="ps-news-card-body">
                            <div class="ps-news-card-meta">
                                <span class="ps-news-cat">Mitigasi</span>
                                <span class="ps-news-card-date">28 Sep 2024</span>
                            </div>
                            <p class="ps-news-card-title">
                                BPBD Jember Pasang Rambu Jalur Evakuasi Bencana di 12 Titik Strategis
                            </p>
                            <span class="ps-news-card-link">
                                Baca
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                                </svg>
                            </span>
                        </div>
                    </a>
                </div>

            </div>
        </div>

    </div>
</section>
