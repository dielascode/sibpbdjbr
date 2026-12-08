<footer class="ps-footer" aria-label="Footer BPBD Jember">
    <div class="ps-container">

        <div class="ps-footer-grid">

            {{-- Brand column --}}
            <div>
                <div class="ps-footer-brand">
                    <img src="{{ asset('images/logo/bpbd-jember.png') }}" alt="Logo BPBD Jember" width="44" height="44">
                    <div>
                        <p class="ps-footer-brand-name">BPBD JEMBER</p>
                        <p class="ps-footer-brand-sub"></p>
                    </div>
                </div>
                <div class="ps-footer-contact">
                    <p>Jl. KH Sidiq No.&thinsp;10, Jember, Jawa Timur, Indonesia</p>
                    <p>Telp / Fax: (0331) 321111</p>
                    <p>bpbd.jemberkab@gmail.com</p>
                </div>
                <div class="ps-social-links">
                    <a href="https://www.instagram.com/bpbd_kab.jember?utm_source=ig_web_button_share_sheet&mdxt=ZDNlZDc0MzIxNw==" class="ps-social-link" aria-label="Instagram BPBD Jember">
                        <img src="{{ asset('assets/1bab9.svg') }}" alt="" aria-hidden="true" width="18" height="18">
                    </a>
                    <a href="https://www.facebook.com/bpbd.jember" class="ps-social-link" aria-label="Facebook BPBD Jember">
                        <img src="{{ asset('assets/0e500.svg') }}" alt="" aria-hidden="true" width="18" height="18">
                    </a>
                    <a href="https://twitter.com/BPBD_Jember" class="ps-social-link" aria-label="Twitter BPBD Jember">
                        <img src="{{ asset('assets/865ca.svg') }}" alt="" aria-hidden="true" width="18" height="18">
                    </a>
                    <a href="https://www.youtube.com/UC-P3juG5uZ6Fv-cxTbD4a3Q" class="ps-social-link" aria-label="YouTube BPBD Jember">
                        <img src="{{ asset('assets/b5998.svg') }}" alt="" aria-hidden="true" width="18" height="18">
                    </a>
                </div>
            </div>

            {{-- Tautan Pemerintah --}}
            <div>
                <p class="ps-footer-col-title">Tautan Pemerintah</p>
                <ul class="ps-footer-links">
                    <li><a href="https://jemberkab.go.id" target="_blank" rel="noopener">Pemerintah Kab. Jember</a></li>
                    <li><a href="https://web.bpbd.jatimprov.go.id" target="_blank" rel="noopener">BPBD Provinsi Jawa Timur</a></li>
                    <li><a href="https://bnpb.go.id" target="_blank" rel="noopener">BNPB RI</a></li>
                    <li><a href="https://kemensos.go.id" target="_blank" rel="noopener">Kementerian Sosial</a></li>
                    <li><a href="https://www.bmkg.go.id" target="_blank" rel="noopener">BMKG Indonesia</a></li>
                </ul>
            </div>

            {{-- Menu Utama  --}}
            <div>
                <p class="ps-footer-col-title">Menu Utama</p>
                <ul class="ps-footer-links">
                    <li><a href="{{ route('public.home') }}">Beranda</a></li>
                    <li><a href="{{ route('public.profil') }}">Profil</a></li>
                    <li><a href="{{ route('public.informasi') }}">Informasi</a></li>
                    <li><a href="{{ route('berita.index') }}">Berita</a></li>
                    <li><a href="{{ route('public.data') }}">Data</a></li>
                    <li><a href="#pusdalops" class="js-kontak">Kontak</a></li>
                </ul>
            </div>

            {{-- Emergency contact --}}
        {{-- Emergency contact --}}
            <div>
                <p class="ps-footer-col-title">Pusdalops PB Jember</p>
                <div class="ps-emergency-box" id="pusdalops">
                    <p class="ps-emergency-label">Siaga 24 Jam / 7 Hari</p>
                    <p class="ps-emergency-number">0851-1103-8166</p>
                    <p class="ps-emergency-note">
                        Hubungi via WhatsApp / Telepon untuk darurat selain 112 (Bebas pulsa).
                    </p>
                </div>
            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="ps-footer-bottom">
            <p class="ps-footer-copy">
                &copy; {{ date('Y') }} BPBD Kabupaten Jember. All Rights Reserved.
            </p>
            <p class="ps-footer-copy">
                Portal resmi informasi kebencanaan dan layanan publik masyarakat.
            </p>
        </div>

    </div>
</footer>
