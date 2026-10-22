@php
    $phases = [
        [
            'title' => 'Prabencana',
            'desc'  => 'Saat belum terjadi bencana: pencegahan, mitigasi, dan kesiapsiagaan.',
            'tugas' => [
                'Menyusun pedoman dan pemetaan daerah rawan bencana.',
                'Melakukan edukasi, sosialisasi, dan simulasi kesiapsiagaan masyarakat.',
                'Membangun sistem peringatan dini (early warning) berbasis masyarakat.'
            ]
        ],
        [
            'title' => 'Tanggap Darurat',
            'desc'  => 'Saat terjadi bencana: penanganan darurat dan perlindungan masyarakat terdampak.',
            'tugas' => [
                'Mengoordinasikan pengerahan tim reaksi cepat (TRC) dan relawan.',
                'Melakukan kaji cepat (rapid assessment) kerusakan dan kebutuhan.',
                'Menyediakan evakuasi dan pemenuhan kebutuhan dasar logistik.'
            ]
        ],
        [
            'title' => 'Pascabencana',
            'desc'  => 'Setelah bencana: rehabilitasi dan rekonstruksi untuk memulihkan wilayah dan masyarakat.',
            'tugas' => [
                'Memperbaiki dan memulihkan infrastruktur pelayanan publik.',
                'Melakukan pendampingan pemulihan sosial, ekonomi, dan psikologis (trauma healing).',
                'Merancang tata ruang aman bencana untuk pembangunan kembali.'
            ]
        ],
    ];
@endphp

<section id="tugas-fungsi" class="ps-profile-section">
    <header class="ps-profile-head ps-reveal">
        <p class="ps-profile-kicker"><b>04</b><i></i>Mandat penanggulangan bencana</p>
        <h2>Tugas dan Fungsi</h2>
    </header>
    
    <div class="ps-profile-phases">
        {{-- Loop utama untuk Fase (Prabencana, Tanggap Darurat, Pascabencana) --}}
        @foreach ($phases as $i => $phase)
            <div class="ps-profile-phase ps-reveal" data-delay="{{ $i * 80 }}">
                <h3>{{ $phase['title'] }}</h3>
                <div>
                    <p class="ps-profile-text">{{ $phase['desc'] }}</p>
                    <ul class="ps-profile-todo-list">
                        
                        {{-- Loop kedua (nested) khusus untuk mencetak butir tugas (<li>) --}}
                        @foreach ($phase['tugas'] as $tugasItem)
                            <li>{{ $tugasItem }}</li>
                        @endforeach
                        
                    </ul>
                </div>
            </div>
        @endforeach
    </div>
</section>