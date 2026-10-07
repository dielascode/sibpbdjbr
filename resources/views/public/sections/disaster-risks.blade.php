{{--
  Disaster Risk Section — 9 expanding panels.
  Banjir (index 2) is the default active panel.
  Panel data is defined inline for static prototype use.
  Replace with @foreach($disasters as ...) once DB integration is ready.
--}}

@php
$disasters = [
    [
        'id'    => 'banjir',
        'title' => 'Banjir',
        'desc'  => 'Banjir adalah bencana paling sering terjadi di Jember. Waspadai luapan sungai dan hujan lebat, terutama di daerah dataran rendah dan sekitar DAS Bedadung.',
        'img'   => 'https://images.unsplash.com/photo-1741081038901-f258dd2f5a1c?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080',
    ],

    [
        'id'    => 'abrasi',
        'title' => 'Abrasi',
        'desc'  => 'Abrasi pantai terjadi akibat erosi gelombang laut yang mengikis garis pantai. Waspadai wilayah pesisir selatan Jember yang rentan terhadap perubahan garis pantai dan kerusakan ekosistem.',
        'img'   => 'https://images.unsplash.com/photo-1663002422178-369db7cc8509?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080',
    ],
    [
        'id'    => 'angin',
        'title' => 'Angin Kencang',
        'desc'  => 'Angin kencang dan puting beliung dapat terjadi pada masa transisi musim. Pantau peringatan cuaca BMKG secara berkala melalui InaTEWS.',
        'img'   => 'https://images.unsplash.com/photo-1505672678657-cc7037095e60?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080',
    ],
    [
        'id'    => 'erupsi',
        'title' => 'Erupsi Gunung Api',
        'desc'  => 'Kabupaten Jember berada di sekitar jalur gunungapi aktif. Waspadai abu vulkanik dan aliran lahar yang dapat membahayakan warga dan lahan pertanian di sekitarnya.',
        'img'   => 'https://images.unsplash.com/photo-1687226012369-36ec24bec4c4?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080',
    ],
    [
        'id'    => 'gempa',
        'title' => 'Gempa Bumi',
        'desc'  => 'Jember terletak di zona seismik aktif. Kenali titik kumpul terdekat dan perkuat struktur bangunan sesuai standar tahan gempa SNI.',
        'img'   => 'https://images.unsplash.com/photo-1581059686229-de26e6ae5dc4?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080',
    ],
    [
        'id'    => 'kebakaran',
        'title' => 'Kebakaran',
        'desc'  => 'Kebakaran permukiman dapat terjadi akibat korsleting listrik maupun kelalaian. Kenali jalur evakuasi terdekat dan simpan nomor pemadam kebakaran.',
        'img'   => 'https://images.unsplash.com/photo-1634468413956-831adf9d5a06?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080',
    ],
    [
        'id'    => 'karhutla',
        'title' => 'Karhutla',
        'desc'  => 'Kebakaran hutan dan lahan rentan terjadi saat musim kemarau panjang. Karhutla menyebabkan kabut asap yang berdampak pada kesehatan dan visibilitas.',
        'img'   => 'https://images.unsplash.com/photo-1615092296061-e2ccfeb2f3d6?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080',
    ],
    [
        'id'    => 'kekeringan',
        'title' => 'Kekeringan',
        'desc'  => 'Kekeringan terjadi saat musim kemarau berkepanjangan, mengancam ketersediaan air bersih dan hasil pertanian. Lakukan konservasi air dan cadangan pangan sejak dini.',
        'img'   => 'https://images.unsplash.com/photo-1645112420345-dab28e11887a?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080',
    ],
    [
        'id'    => 'longsor',
        'title' => 'Tanah Longsor',
        'desc'  => 'Lereng pegunungan Jember rentan terhadap longsor saat musim hujan intensitas tinggi. Hindari area lereng curam dan ikuti jalur evakuasi resmi.',
        'img'   => 'https://images.unsplash.com/photo-1558448495-5ef3fce92344?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&w=1080',
    ],
];
$defaultActive = 0; 
@endphp

<section class="ps-disaster" aria-labelledby="ps-disaster-title">
    <div class="ps-container">

        {{-- Header --}}
        <div class="ps-disaster-header ps-reveal">
            <p class="ps-disaster-eyebrow">Edukasi Kebencanaan</p>
            <h2 class="ps-disaster-title" id="ps-disaster-title">Kenali Risiko Bencana Jember</h2>
            <p class="ps-disaster-desc">
                Pahami jenis-jenis bencana yang berpotensi terjadi di Kabupaten Jember dan langkah
                kesiapsiagaan yang perlu dilakukan.
            </p>
        </div>

        {{-- Desktop: 9 expanding panels --}}
        <div class="ps-disaster-panels" id="ps-disaster-panels" role="tablist" aria-label="Kategori bencana">
            @foreach($disasters as $i => $d)
            <button
                class="ps-panel {{ $i === $defaultActive ? 'active' : '' }}"
                data-index="{{ $i }}"
                role="tab"
                aria-selected="{{ $i === $defaultActive ? 'true' : 'false' }}"
                aria-label="Lihat informasi {{ $d['title'] }}"
                aria-expanded="{{ $i === $defaultActive ? 'true' : 'false' }}"
            >
                <img class="ps-panel-bg" src="{{ $d['img'] }}" alt="{{ $d['title'] }}" loading="lazy">
                <div class="ps-panel-overlay" aria-hidden="true"></div>

                {{-- Collapsed label (hidden when active via CSS) --}}
                <div class="ps-panel-collapsed-label" aria-hidden="true">
                    <span>{{ $d['title'] }}</span>
                </div>

                {{-- Active content (shown only when active via CSS) --}}
                <div class="ps-panel-content" role="tabpanel" id="ps-panel-content-{{ $i }}">
                    <span class="ps-panel-tag">{{ $d['title'] }}</span>
                    <p class="ps-panel-desc">{{ $d['desc'] }}</p>
                    <a href="#" class="ps-panel-link">
                        Pelajari Lebih Lanjut
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </button>
            @endforeach
        </div>

        {{-- Mobile: scrollable cards --}}
        <div class="ps-disaster-mobile">
            <div class="ps-disaster-mobile-scroll" id="ps-disaster-mobile-scroll">
                @foreach($disasters as $i => $d)
                <div class="ps-disaster-mobile-card {{ $i === $defaultActive ? 'active' : '' }}"
                     data-index="{{ $i }}"
                     tabindex="0"
                     role="button"
                     aria-label="{{ $d['title'] }}">
                    <img src="{{ $d['img'] }}" alt="{{ $d['title'] }}" loading="lazy">
                    <div class="ps-disaster-mobile-overlay" aria-hidden="true"></div>
                    <div class="ps-disaster-mobile-body">
                        <span class="ps-disaster-mobile-tag">{{ $d['title'] }}</span>
                        <p class="ps-disaster-mobile-desc">{{ $d['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Dot indicators --}}
            <div class="ps-disaster-dots" role="tablist" aria-label="Pilih kategori bencana">
                @foreach($disasters as $i => $d)
                <button class="ps-disaster-dot {{ $i === $defaultActive ? 'active' : '' }}"
                        data-index="{{ $i }}"
                        aria-label="{{ $d['title'] }}"
                        role="tab"
                        aria-selected="{{ $i === $defaultActive ? 'true' : 'false' }}">
                </button>
                @endforeach
            </div>
        </div>

    </div>
</section>
