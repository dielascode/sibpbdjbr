<nav class="ps-navbar" id="ps-navbar" aria-label="Navigasi utama">
    <div class="ps-container">
        <div class="ps-navbar-inner">

            {{-- Brand --}}
            <a href="{{ url('/') }}" class="ps-brand" aria-label="BPBD Jember - Beranda">
                <img src="{{ asset('assets/ee611.png') }}" alt="Logo BPBD Jember" width="36" height="36">
                <div>
                    <p class="ps-brand-name">BPBD JEMBER</p>
                </div>
            </a>

            {{-- Desktop links --}}
            <ul class="ps-nav-links" role="list">
                <li><a href="{{ url('nyobak') }}" class="active">Beranda</a></li>
                <li><a href="{{ url('profil') }}">Profil</a></li>
                <li><a href="#">Informasi</a></li>
                <li><a href="{{ url('berita') }}">Berita</a></li>
                <li><a href="#">Data</a></li>
                <li><a href="#">Kontak</a></li>
            </ul>

            {{-- Hamburger --}}
            <button class="ps-hamburger" id="ps-hamburger" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="ps-mobile-menu">
                <svg id="ps-icon-open" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg id="ps-icon-close" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" style="display:none">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div class="ps-mobile-menu" id="ps-mobile-menu" aria-hidden="true">
        <div class="ps-mobile-menu-inner">
            <a href="{{ url('/') }}">Beranda</a>
            <a href="{{ url('profil') }}">Profil</a>
            <a href="#">Informasi</a>
            <a href="{{ url('berita') }}">Berita</a>
            <a href="#">Data</a>
            <a href="#">Kontak</a>
        </div>
    </div>
</nav>
