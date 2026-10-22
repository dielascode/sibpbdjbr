@php
    $groups = [
        ['label' => 'Identitas dan Arah Instansi', 'items' => [
            ['tentang-kami', '01', 'Tentang Kami'],
            ['sejarah-bpbd', '02', 'Sejarah BPBD'],
            ['visi-misi', '03', 'Visi dan Misi'],
        ]],
        ['label' => 'Mandat dan Organisasi', 'items' => [
            ['tugas-fungsi', '04', 'Tugas dan Fungsi'],
            ['struktur-organisasi', '05', 'Struktur Organisasi'],
            ['bidang', '06', 'Bidang'],
        ]],
    ];
@endphp

{{-- Desktop sidebar --}}
<aside class="ps-profile-sidebar">
    <nav class="ps-profile-sidenav" aria-label="Navigasi profil">
        @foreach ($groups as $gi => $group)
            <div class="ps-profile-sidegroup">
                <p class="ps-profile-sidelabel">{{ $gi + 1 }}. {{ $group['label'] }}</p>
                <ul>
                    @foreach ($group['items'] as [$id, $no, $title])
                        <li>
                            <a href="#{{ $id }}" data-ps-profile-link="{{ $id }}">
                                <span>{{ $no }}</span>{{ $title }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>
</aside>

{{-- Tablet / mobile horizontal scroller --}}
<nav class="ps-profile-tabs" aria-label="Navigasi profil">
    <div class="ps-profile-tabs-track">
        @foreach ($groups as $gi => $group)
            @if ($gi > 0)<i class="ps-profile-tabs-sep" aria-hidden="true"></i>@endif
            @foreach ($group['items'] as [$id, $no, $title])
                <a href="#{{ $id }}" data-ps-profile-link="{{ $id }}"><span>{{ $no }}</span>{{ $title }}</a>
            @endforeach
        @endforeach
    </div>
</nav>
