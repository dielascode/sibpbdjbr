@php $feat = collect($list)->firstWhere('slug', 'banjir'); @endphp
<div class="inf-content">
    <header class="inf-intro">
        <div>
            <div class="inf-kicker"><b>01</b><i></i><span>Ringkasan</span></div>
            <h2 class="inf-h2">Memahami Risiko Adalah Langkah Pertama.</h2>
        </div>
        <p class="inf-lead">Pengetahuan kebencanaan membantu keluarga dan lingkungan mengambil keputusan yang tepat sebelum, saat, dan sesudah bencana. Kesiapsiagaan yang dilatih sejak dini adalah bekal terbaik bagi masyarakat Kabupaten Jember.</p>
    </header>

    <section class="inf-featured" aria-label="Panduan unggulan">
        <a href="{{ route('public.informasi', ['slug' => $feat['slug']]) }}" class="inf-photo" tabindex="-1" aria-hidden="true">
            @if ($assetExists($feat['photo']))
                <img src="{{ $dir }}/{{ $feat['photo'] }}" alt="">
            @else
                <span class="inf-photo__placeholder">Ilustrasi belum tersedia</span>
            @endif
        </a>
        <div class="inf-featured__card">
            <span class="inf-tag">Panduan Unggulan</span>
            <h3>{{ $feat['name'] }}</h3>
            <p>{{ $feat['lead'] }}</p>
            <a href="{{ route('public.informasi', ['slug' => $feat['slug']]) }}" class="inf-link inf-link--orange">Pelajari Panduan →</a>
        </div>
    </section>

    <section aria-labelledby="inf-explore">
        <div class="inf-grid-head"><div>
            <div class="inf-kicker"><b>02</b><i></i><span>Jelajahi Panduan Bencana</span></div>
            <h2 class="inf-h2" id="inf-explore" style="font-size:clamp(1.7rem,3vw,2.5rem)">Sembilan jenis bencana</h2>
        </div></div>
        <div class="inf-grid">
            @foreach ($list as $i => $x)
                @php
                    $info = count($x['stages']) ? count($x['stages']).' tahap panduan'.(!empty($x['tips']) ? ' + Tips Siaga' : '') : (!empty($x['tips']) ? 'Tips Siaga' : 'Materi segera hadir');
                @endphp
                <a href="{{ route('public.informasi', ['slug' => $x['slug']]) }}" class="inf-tile" aria-label="Buka panduan {{ $x['name'] }}">
                    <span class="inf-photo">
                        @if ($assetExists($x['photo']))
                            <img src="{{ $dir }}/{{ $x['photo'] }}" alt="" loading="lazy">
                        @else
                            <span class="inf-photo__placeholder">Ilustrasi belum tersedia</span>
                        @endif
                    </span>
                    <span class="inf-tile__body">
                        <span><span class="inf-tile__no">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $x['name'] }}</h3><small>{{ $info }}</small></span>
                        <span class="inf-tile__arrow">→</span>
                    </span>
                </a>
            @endforeach
        </div>
        <p class="inf-note">Materi panduan bersumber dari poster dan infografis resmi BPBD (PREDIKT! Preparedness for Disaster Toolkit dan Tips Siaga Bencana). Foto pada halaman ini bersifat ilustratif.</p>
    </section>
</div>
