@php
    $milestones = [
        [
            'tahun' => '2011', 
            'title' => 'Pembentukan', 
            'desc'  => 'Dasar hukum, tanggal, dan latar belakang pembentukan BPBD Kabupaten Jember.'
        ],
        [
            'tahun' => '2016', 
            'title' => 'Penguatan kelembagaan', 
            'desc'  => 'Perubahan kedudukan, susunan organisasi, serta tugas dan fungsi.'
        ],
        [
            'tahun' => '2020', 
            'title' => 'Pengembangan layanan', 
            'desc'  => 'Perkembangan program, layanan, dan kerja sama penanggulangan bencana.'
        ],
        [
            'tahun' => '2026', 
            'title' => 'Saat ini', 
            'desc'  => 'Kondisi kelembagaan terkini dan arah pengembangan ke depan.'
        ],
    ];
@endphp

<section id="sejarah-bpbd" class="ps-profile-section">
    <header class="ps-profile-head ps-reveal">
        <p class="ps-profile-kicker"><b>02</b><i></i>Identitas dan Arah Instansi</p>
        <h2>Sejarah BPBD</h2>
    </header>
    
    <ol class="ps-profile-timeline">
        {{-- Loop utama menggunakan array asosiatif $milestone --}}
        @foreach ($milestones as $i => $milestone)
            <li class="ps-reveal" data-delay="{{ $i * 80 }}">
                <span class="ps-profile-timeline-dot" aria-hidden="true"></span>
                
                {{-- Memanggil data tahun dari array --}}
                <p class="ps-profile-year">{{ $milestone['tahun'] }}</p>
                
                <h3>{{ $milestone['title'] }}</h3>
                <p class="ps-profile-text">{{ $milestone['desc'] }}</p>
            </li>
        @endforeach
    </ol>
</section>