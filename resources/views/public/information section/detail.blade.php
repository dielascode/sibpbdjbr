@php
    $pad = fn ($n) => str_pad($n, 2, '0', STR_PAD_LEFT);
    $prev = $list[($idx - 1 + count($list)) % count($list)];
    $next = $list[($idx + 1) % count($list)];
    $hasAny = count($d['stages']) || !empty($d['tips']);
@endphp
<div class="inf-content">
    <nav class="inf-crumbs" aria-label="Breadcrumb"><ol>
        <li><a href="{{ route('public.nyobak') }}">Beranda</a></li>
        <li><a href="{{ route('public.informasi') }}">Informasi</a></li>
        <li><a href="{{ route('public.informasi') }}">Panduan Bencana</a></li>
        <li aria-current="page">{{ $d['name'] }}</li>
    </ol></nav>

    <header class="inf-detail-head">
        <div>
            <div class="inf-kicker"><b>{{ $pad($idx + 2) }}</b><i></i><span>Panduan Bencana</span></div>
            <h1 class="inf-h2 inf-display">{{ $d['name'] }}</h1>
            <p class="inf-lead" style="margin-top:20px">{{ $d['lead'] }}</p>
            <div class="inf-chips">
                @if (count($d['stages']))<span class="inf-chip inf-chip--accent">{{ count($d['stages']) }} tahap panduan</span>@endif
                @if (!empty($d['tips']))<span class="inf-chip">Tips Siaga</span>@endif
                @if (count($docs))<span class="inf-chip">{{ count($docs) }} materi resmi</span>@endif
            </div>
        </div>
        <div class="inf-photo" @if (!$assetExists($d['photo'])) role="img" aria-label="Ilustrasi {{ $d['name'] }} belum tersedia" @endif>
            @if ($assetExists($d['photo']))
                <img src="{{ $dir }}/{{ $d['photo'] }}" alt="Ilustrasi foto {{ $d['name'] }}">
            @else
                <span class="inf-photo__placeholder">Ilustrasi belum tersedia</span>
            @endif
        </div>
    </header>

    @unless ($hasAny)
        <section class="inf-empty">
            <h3>Materi panduan resmi belum tersedia.</h3>
            <p>Panduan tindakan untuk {{ $d['name'] }} belum termuat dalam arsip materi BPBD. Halaman ini akan diperbarui setelah materi resmi tersedia.</p>
            <a href="{{ route('public.informasi') }}" class="inf-link">Kembali ke Ringkasan →</a>
        </section>
    @endunless

    @if (count($d['stages']))
        <section aria-label="Tahapan panduan {{ $d['name'] }}" data-inf-tabs>
            <div class="inf-tabs" role="tablist" aria-label="Tahapan bencana">
                @foreach ($d['stages'] as $i => $s)
                    <button type="button" role="tab" id="inf-tab-{{ $i }}" class="inf-tab" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="inf-panel-{{ $i }}" tabindex="{{ $i === 0 ? 0 : -1 }}"><i>{{ $pad($i + 1) }}</i>{{ $s['tab'] }}</button>
                @endforeach
            </div>
            @foreach ($d['stages'] as $i => $s)
                <div id="inf-panel-{{ $i }}" role="tabpanel" aria-labelledby="inf-tab-{{ $i }}" class="inf-stage {{ $i % 2 ? 'is-flip' : '' }}" @if($i) hidden @endif>
                    <div>
                        <div class="inf-stage__head"><span class="inf-stage__count">Tahap {{ $pad($i + 1) }} dari {{ $pad(count($d['stages'])) }}</span><h3>{{ $s['title'] }}</h3></div>
                        <ol class="inf-steps">@foreach ($s['steps'] as $t)<li><p>{{ $t }}</p></li>@endforeach</ol>
                    </div>
                    <figure class="inf-poster-fig">
                        @if ($assetExists($s['poster']))
                            <button type="button" class="inf-poster-fig__frame" data-lb-src="{{ $dir }}/{{ $s['poster'] }}" data-lb-title="{{ $s['title'] }}"><img src="{{ $dir }}/{{ $s['poster'] }}" alt="Poster BPBD: {{ $s['title'] }}" loading="lazy"></button>
                            <figcaption><span class="inf-poster-fig__label">Referensi visual</span>Poster asli BPBD. Instruksi di samping disusun ulang dari poster ini tanpa mengubah maknanya.</figcaption>
                        @else
                            <div class="inf-poster-placeholder">Poster belum tersedia</div>
                        @endif
                    </figure>
                </div>
            @endforeach
        </section>
    @endif

    @if (!empty($d['tips']))
        @php
            $tipsPosterAvailable = $assetExists($d['tips']['poster']);
            $tdoc = ['src' => "$dir/{$d['tips']['poster']}", 'title' => $d['tips']['title']];
        @endphp
        <section class="inf-tips {{ $tipsPosterAvailable ? 'has-fig' : '' }}" aria-labelledby="inf-tips-h">
            <div>
                <div class="inf-kicker"><b>+</b><i></i><span>Edukasi Tambahan</span></div>
                <h3 id="inf-tips-h">{{ $d['tips']['title'] }}</h3>
                <p class="inf-tips__sub">Tips siaga dari materi BPBD, disajikan sebagai edukasi tambahan di luar tahapan sebelum, saat, dan sesudah bencana.</p>
                @foreach ($d['tips']['groups'] as $gi => $g)
                    <div class="inf-tips__group" @if($gi === 0) style="margin-top:28px" @endif>
                        @if (!empty($g['label']))<span class="inf-tips__label">{{ $g['label'] }}</span>@endif
                        <ol class="inf-tips__list">@foreach ($g['items'] as $i => $t)<li><span>{{ $pad($i + 1) }}</span><p>{{ $t }}</p></li>@endforeach</ol>
                    </div>
                @endforeach
            </div>
            @if ($tipsPosterAvailable)
                <div class="inf-tips__fig">
                    <a class="inf-photo" href="{{ $tdoc['src'] }}" data-lb-src="{{ $tdoc['src'] }}" data-lb-title="{{ $tdoc['title'] }}"><img src="{{ $tdoc['src'] }}" alt="Infografis {{ $tdoc['title'] }}" loading="lazy"></a>
                    <div class="inf-actions">
                        <button type="button" class="inf-btn" data-lb-src="{{ $tdoc['src'] }}" data-lb-title="{{ $tdoc['title'] }}">Lihat ukuran penuh</button>
                        <a class="inf-btn" href="{{ $tdoc['src'] }}" download>Unduh</a>
                    </div>
                </div>
            @else
                <p class="inf-tips__sub">Infografis tips belum tersedia untuk diunduh.</p>
            @endif
        </section>
    @endif

    @if (count($docs))
        <section class="inf-official" aria-labelledby="inf-official-h">
            <div class="inf-kicker"><b>★</b><i></i><span>Materi Resmi BPBD</span></div>
            <h2 class="inf-h2" id="inf-official-h" style="font-size:clamp(1.6rem,3vw,2.3rem)">Poster dan infografis asli</h2>
            <p class="inf-lead" style="margin-top:14px">Dokumen asli dipertahankan sebagai rujukan. Lihat dalam ukuran penuh atau unduh untuk dicetak dan dibagikan.</p>
            <div class="inf-official__grid">
                @foreach ($docs as $doc)
                    <article class="inf-doc" @if($doc['wide']) style="grid-column:span 2" @endif>
                        <button type="button" class="inf-doc__thumb {{ $doc['wide'] ? 'is-wide' : '' }}" data-lb-src="{{ $doc['src'] }}" data-lb-title="{{ $doc['title'] }}"><img src="{{ $doc['src'] }}" alt="" loading="lazy"></button>
                        <h4>{{ $doc['title'] }}</h4><small>{{ $doc['sub'] }}</small>
                        <div class="inf-actions">
                            <button type="button" class="inf-btn" data-lb-src="{{ $doc['src'] }}" data-lb-title="{{ $doc['title'] }}">Lihat ukuran penuh</button>
                            <a class="inf-btn" href="{{ $doc['src'] }}" download>Unduh</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <nav class="inf-pager" aria-label="Panduan lainnya">
        <a href="{{ route('public.informasi', ['slug' => $prev['slug']]) }}"><small>Sebelumnya</small><strong>{{ $prev['name'] }}</strong></a>
        <a href="{{ route('public.informasi', ['slug' => $next['slug']]) }}"><small>Berikutnya</small><strong>{{ $next['name'] }}</strong></a>
    </nav>
</div>
