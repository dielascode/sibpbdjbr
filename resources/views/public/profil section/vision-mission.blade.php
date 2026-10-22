@php
    // Redaksi resmi dari dokumen Profil BPBD Kabupaten Jember — jangan diubah tanpa verifikasi.
    $misi = [
        'Meningkatkan kapasitas kelembagaan dalam penyelenggaraan penanggulangan bencana.',
        'Meningkatkan upaya pencegahan, mitigasi dan kesiapsiagaan masyarakat terhadap risiko bencana.',
        'Mewujudkan pelayanan penanganan darurat bencana yang cepat, tepat, efektif dan efisien.',
        'Meningkatkan kualitas rehabilitasi dan rekonstruksi pascabencana.',
        'Memperkuat koordinasi, kolaborasi dan sinergi antara pemerintah, dunia usaha, akademisi, media serta masyarakat dalam penyelenggaraan penanggulangan bencana.',
    ];
    $motto = [
        ['Tangkas', 'berarti bekerja secara cepat, profesional, disiplin, dan sigap dalam setiap pelaksanaan tugas penanggulangan bencana.'],
        ['Tanggap', 'berarti mampu merespons setiap kejadian bencana secara cepat, tepat, terkoordinasi, dan berorientasi pada keselamatan masyarakat.'],
        ['Tangguh', 'berarti mewujudkan masyarakat dan daerah yang memiliki kemampuan untuk mencegah, menghadapi, serta pulih dari bencana secara mandiri dan berkelanjutan.'],
    ];
@endphp
<section id="visi-misi" class="ps-profile-section">
    <header class="ps-profile-head ps-reveal">
        <p class="ps-profile-kicker"><b>03</b><i></i>Identitas dan Arah Instansi</p>
        <h2>Visi dan Misi</h2>
    </header>

    <div class="ps-profile-vision ps-reveal">
        <span class="ps-profile-vision-quote" aria-hidden="true">“</span>
        <p class="ps-profile-vision-label">Visi</p>
        <blockquote>“Terwujudnya Kabupaten Jember yang Tangguh, Aman, dan Berketahanan terhadap Bencana.”</blockquote>
    </div>

    <div class="ps-profile-mission">
        <div class="ps-reveal">
            <p class="ps-profile-vision-label ps-profile-label-dark">Misi</p>
            <p class="ps-profile-mission-intro">Untuk mewujudkan visi tersebut, BPBD Kabupaten Jember menetapkan misi sebagai berikut:</p>
        </div>
        <ol class="ps-profile-mission-list">
            @foreach ($misi as $i => $m)
                <li class="ps-reveal" data-delay="{{ $i * 60 }}">
                    <b>{{ $i + 1 }}</b>
                    <p>{{ $m }}</p>
                </li>
            @endforeach
        </ol>
    </div>

    <div class="ps-profile-motto ps-reveal">
        <p class="ps-profile-vision-label ps-profile-label-dark">Motto</p>
        <p class="ps-profile-motto-title">TANGKAS • TANGGAP • TANGGUH</p>
        <dl>
            @foreach ($motto as [$k, $v])
                <div><dt>{{ $k }}</dt><dd>{{ $k }} {{ $v }}</dd></div>
            @endforeach
        </dl>
    </div>
</section>
