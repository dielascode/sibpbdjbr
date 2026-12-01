<section id="sumber-data" class="dt-section dt-section--last" aria-labelledby="h-src">
    <header class="dt-head">
        <div class="dt-kicker"><b>05</b><i></i><span>Transparansi</span></div>
        <h2 id="h-src">Sumber Data dan Pembaruan</h2>
        <p>Setiap kelompok data memiliki waktu pembaruan dan waktu pengambilan tersendiri.</p>
    </header>
    <ul class="dt-sources">
        @foreach ([
            ['forecast', 'BMKG — Prakiraan Cuaca', 'https://data.bmkg.go.id/prakiraan-cuaca/'],
            ['alerts', 'BMKG — Peringatan Dini Cuaca', 'https://data.bmkg.go.id/peringatan-dini-cuaca/'],
            ['quake', 'BMKG — Informasi Gempabumi', 'https://data.bmkg.go.id/gempabumi/'],
        ] as [$key, $name, $href])
            <li>
                <h3>{{ $name }}</h3>
                <dl>
                    <div><dt>Penyedia</dt><dd>BMKG</dd></div>
                    <div><dt>Pembaruan data</dt><dd data-dt-src-updated="{{ $key }}">—</dd></div>
                    <div><dt>Diambil aplikasi</dt><dd data-dt-src-fetched="{{ $key }}">—</dd></div>
                </dl>
                <a class="dt-link" href="{{ $href }}" target="_blank" rel="noreferrer">Sumber resmi</a>
            </li>
        @endforeach
    </ul>
    <p class="dt-credit">Data bersumber dari BMKG (Badan Meteorologi, Klimatologi, dan Geofisika).</p>
    <div class="dt-mode">
        <div>
            <strong>Status integrasi</strong>
            <p data-dt-modetext></p>
        </div>
        <div class="dt-seg" role="group" aria-label="Mode data">
            <button type="button" data-mode="simulation">Simulasi UI</button>
            <button type="button" data-mode="api">API Laravel</button>
        </div>
    </div>
</section>
