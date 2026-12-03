@php
    $headOfficial = $headOfficial ?? \App\Models\OrganizationStructure::active()
        ->where('tier', \App\Models\OrganizationStructure::TIER_HEAD)
        ->ordered()
        ->first();

    $divisionOfficials = $divisionOfficials ?? \App\Models\OrganizationStructure::active()
        ->where('tier', \App\Models\OrganizationStructure::TIER_DIVISION)
        ->ordered()
        ->get();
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
                @if ($headOfficial || $divisionOfficials->isNotEmpty())
                    {{-- Bagian Root (Kepala Badan) --}}
                    @if ($headOfficial)
                        <div class="ps-profile-tree-root">
                            <div class="ps-profile-node ps-profile-node--head">
                                <strong>{{ $headOfficial->unit_name }}</strong>
                                <span>{{ $headOfficial->official_name }}</span>
                            </div>
                        </div>
                    @endif

                    {{-- Bagian Cabang (Bidang & Sekretariat) --}}
                    @if ($divisionOfficials->isNotEmpty())
                        <div class="ps-profile-tree-row">
                            @foreach ($divisionOfficials as $division)
                                <div class="ps-profile-tree-item">
                                    <div class="ps-profile-node">
                                        <strong>{{ $division->unit_name }}</strong>
                                        @if ($division->position_title)
                                            <span>{{ $division->position_title }}</span>
                                        @endif
                                        <span>{{ $division->official_name }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="ps-profile-tree-root">
                        <div class="ps-profile-node">
                            <strong>Belum ada data struktur organisasi</strong>
                            <span>Data struktur organisasi yang aktif akan ditampilkan di sini.</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>