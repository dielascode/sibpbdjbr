<nav class="ps-navbar" id="ps-navbar" aria-label="Navigasi utama">
    <div class="ps-container">
        <div class="ps-navbar-inner">

            {{-- Brand --}}
            <a href="{{ route('public.nyobak') }}" class="ps-brand" aria-label="BPBD Jember - Beranda">
                <img src="{{ asset('assets/ee611.png') }}" alt="Logo BPBD Jember" width="36" height="36">
                <div>
                    <p class="ps-brand-name">BPBD JEMBER</p>
                </div>
            </a>

            {{-- Desktop links --}}
            <ul class="ps-nav-links" role="list">
                <li><a href="{{ route('public.nyobak') }}" class="{{ request()->routeIs('public.nyobak') ? 'active' : '' }}" @if(request()->routeIs('public.nyobak')) aria-current="page" @endif>Beranda</a></li>
                <li><a href="{{ route('public.profil') }}" class="{{ request()->routeIs('public.profil') ? 'active' : '' }}" @if(request()->routeIs('public.profil')) aria-current="page" @endif>Profil</a></li>
                <li><a href="{{ route('public.informasi') }}" class="{{ request()->routeIs('public.informasi') ? 'active' : '' }}" @if(request()->routeIs('public.informasi')) aria-current="page" @endif>Informasi</a></li>
                <li><a href="{{ route('berita.index') }}" class="{{ request()->routeIs('berita.*') ? 'active' : '' }}" @if(request()->routeIs('berita.*')) aria-current="page" @endif>Berita</a></li>
                <li><a href="{{ route('public.data') }}" class="{{ request()->routeIs('public.data') ? 'active' : '' }}" @if(request()->routeIs('public.data')) aria-current="page" @endif>Data</a></li>
                <li><a href="#pusdalops" class="js-kontak">Kontak</a></li>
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
            <a href="{{ route('public.nyobak') }}" @if(request()->routeIs('public.nyobak')) aria-current="page" @endif>Beranda</a>
            <a href="{{ route('public.profil') }}" @if(request()->routeIs('public.profil')) aria-current="page" @endif>Profil</a>
            <a href="{{ route('public.informasi') }}" @if(request()->routeIs('public.informasi')) aria-current="page" @endif>Informasi</a>
            <a href="{{ route('berita.index') }}" @if(request()->routeIs('berita.*')) aria-current="page" @endif>Berita</a>
            <a href="{{ route('public.data') }}" @if(request()->routeIs('public.data')) aria-current="page" @endif>Data</a>
            <a href="#pusdalops" class="js-kontak">Kontak</a>
        </div>
    </div>
</nav>
