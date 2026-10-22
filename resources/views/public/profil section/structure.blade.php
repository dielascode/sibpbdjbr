@php
    // Data untuk pucuk pimpinan (Root)
    $kepalaBadan = [
        'jabatan' => 'Kepala Badan (KABAN)',
        'nama'    => '[Nama Kaban BPBD Jember]'
    ];

    // Data untuk unit dan bidang di bawahnya
    $units = [
        [
            'unit'       => 'Sekretariat',
            'nama_resmi' => 'Sekretaris Badan',
            'pejabat'    => '[Nama Sekretaris]'
        ],
        [
            'unit'       => 'Bidang 1',
            'nama_resmi' => 'Bidang Pencegahan & Kesiapsiagaan',
            'pejabat'    => '[Nama Kabid 1]'
        ],
        [
            'unit'       => 'Bidang 2',
            'nama_resmi' => 'Bidang Kedaruratan & Logistik',
            'pejabat'    => '[Nama Kabid 2]'
        ],
        [
            'unit'       => 'Bidang 3',
            'nama_resmi' => 'Bidang Rehabilitasi & Rekonstruksi',
            'pejabat'    => '[Nama Kabid 3]'
        ],
    ];
@endphp

<section id="struktur-organisasi" class="ps-profile-section">
    <header class="ps-profile-head ps-reveal">
        <p class="ps-profile-kicker"><b>05</b><i></i>Mandat dan Organisasi</p>
        <h2>Struktur Organisasi</h2>
    </header>
    
    <div class="ps-reveal" data-ps-orgchart>
        <div class="ps-profile-org-toolbar">
            <p>Geser bagan atau gunakan kontrol zoom pada layar kecil.</p>
            <div role="group" aria-label="Kontrol zoom bagan">
                <button type="button" data-ps-zoom="out" aria-label="Perkecil bagan">−</button>
                <button type="button" data-ps-zoom="reset" aria-label="Atur ulang zoom" data-ps-zoom-value>100%</button>
                <button type="button" data-ps-zoom="in" aria-label="Perbesar bagan">+</button>
            </div>
        </div>
        
        <div class="ps-profile-org-scroll" tabindex="0" role="region" aria-label="Bagan struktur organisasi, dapat digeser">
            <div class="ps-profile-tree" data-ps-orgchart-inner>
                
                {{-- Bagian Root (Kepala Badan) --}}
                <div class="ps-profile-tree-root">
                    <div class="ps-profile-node ps-profile-node--head">
                        <strong>{{ $kepalaBadan['jabatan'] }}</strong>
                        <span>{{ $kepalaBadan['nama'] }}</span>
                    </div>
                </div>
                
                {{-- Bagian Cabang (Bidang & Sekretariat) --}}
                <div class="ps-profile-tree-row">
                    @foreach ($units as $unit)
                        <div class="ps-profile-tree-item">
                            <div class="ps-profile-node">
                                <strong>{{ $unit['unit'] }}</strong>
                                <span>{{ $unit['nama_resmi'] }}</span>
                                <span>{{ $unit['pejabat'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
                
            </div>
        </div>
    </div>
</section>