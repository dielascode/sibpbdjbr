{{--
  Disaster Risk Section — expanding panels.
  Data dinamis dari tabel mitigations (kelola lewat admin Panduan Bencana):
    name → judul, lead → deskripsi, photo → gambar, slug → link ke halaman Informasi.
  Urutan panel mengikuti "Urutan di Sidebar" di admin.
--}}

@php
$disasters = \App\Models\Mitigation::orderBy('sort_order')->orderBy('id')->get()
    ->map(fn ($m) => [
        'id'    => $m->slug,
        'title' => $m->name,
        'desc'  => $m->lead
            ? \Illuminate\Support\Str::limit($m->lead, 200)
            : 'Panduan mitigasi '.$m->name.' akan segera hadir.',
        'img'   => ($m->photo && is_file(public_path('assets/informasi/'.$m->photo)))
            ? asset('assets/informasi/'.$m->photo)
            : null,
        'url'   => route('public.informasi', ['slug' => $m->slug]),
    ])
    ->values()
    ->all();

// Panel yang terbuka di awal: Banjir jika ada, selain itu panel pertama
$defaultActive = collect($disasters)->search(fn ($x) => $x['id'] === 'banjir');
$defaultActive = $defaultActive === false ? 0 : $defaultActive;
@endphp

@if (count($disasters))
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

        {{-- Desktop: expanding panels --}}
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
                @if ($d['img'])
                    <img class="ps-panel-bg" src="{{ $d['img'] }}" alt="{{ $d['title'] }}" loading="lazy">
                @endif
                <div class="ps-panel-overlay" aria-hidden="true"></div>

                {{-- Collapsed label (hidden when active via CSS) --}}
                <div class="ps-panel-collapsed-label" aria-hidden="true">
                    <span>{{ $d['title'] }}</span>
                </div>

                {{-- Active content (shown only when active via CSS) --}}
                <div class="ps-panel-content" role="tabpanel" id="ps-panel-content-{{ $i }}">
                    <span class="ps-panel-tag">{{ $d['title'] }}</span>
                    <p class="ps-panel-desc">{{ $d['desc'] }}</p>
                    <a href="{{ $d['url'] }}" class="ps-panel-link">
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
                    @if ($d['img'])
                        <img src="{{ $d['img'] }}" alt="{{ $d['title'] }}" loading="lazy">
                    @endif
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
@endif