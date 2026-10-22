<section id="bidang" class="ps-profile-section">
    <header class="ps-profile-head ps-reveal">
        <p class="ps-profile-kicker"><b>06</b><i></i>Mandat dan Organisasi</p>
        <h2>Bidang</h2>
    </header>

    @php
        $dataBidang = [
            [
                'nama' => 'Bidang Pencegahan dan Kesiapsiagaan',
                'tanggung_jawab' => 'Fokus pada mitigasi dan edukasi bencana',
                'cakupan' => 'Penyusunan kajian risiko, gladi posko, dan sosialisasi masyarakat'
            ],
            [
                'nama' => 'Bidang Kedaruratan dan Logistik',
                'tanggung_jawab' => 'Penanganan cepat saat terjadi bencana',
                'cakupan' => 'Pencarian, penyelamatan (SAR), evakuasi, dan distribusi bantuan'
            ],
            [
                'nama' => 'Bidang Rehabilitasi dan Rekonstruksi',
                'tanggung_jawab' => 'Pemulihan pasca bencana',
                'cakupan' => 'Perbaikan infrastruktur, pemulihan sosial, dan ekonomi'
            ]
        ];
    @endphp

    <div class="ps-profile-divisions">
        @foreach ($dataBidang as $bidang)
            {{-- $loop->index otomatis mulai dari 0, 1, 2, dst. Sangat pas untuk delay --}}
            <div class="ps-profile-division ps-reveal" data-delay="{{ $loop->index * 80 }}">
                {{-- $loop->iteration otomatis mulai dari 1, 2, 3, dst --}}
                <span class="ps-profile-division-no">0{{ $loop->iteration }}</span>
                <div>
                    <h3>{{ $bidang['nama'] }}</h3>
                    <p>Tanggung jawab: {{ $bidang['tanggung_jawab'] }}</p>
                </div>
                <p>Cakupan pekerjaan: {{ $bidang['cakupan'] }}</p>
            </div>
        @endforeach
    </div>

</section>