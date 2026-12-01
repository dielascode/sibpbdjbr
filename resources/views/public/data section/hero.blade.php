{{-- Satu-satunya hero halaman Data. Atmosfer (canvas) dan isi berubah mengikuti kondisi prakiraan. --}}
<header class="dt-hero">
    <canvas class="dt-hero__canvas" data-dt-canvas aria-hidden="true"></canvas>
    <div class="dt-hero__shade"></div>
    <div class="dt-container dt-hero__inner">
        <div class="dt-hero__copy">
            <span class="dt-eyebrow">Pusat Data Meteorologi dan Geofisika</span>
            <h1><span>Memantau.</span><span>Memahami.</span><span>Mengantisipasi.</span></h1>
            <p>Pusat informasi cuaca dan geofisika untuk membantu masyarakat memahami kondisi alam, mengikuti perkembangan cuaca, dan meningkatkan kewaspadaan terhadap potensi ancaman.</p>
        </div>
        <div class="dt-hero__now" aria-live="polite" data-dt-now><p class="dt-now__cond">Memuat prakiraan…</p></div>
    </div>
    <div class="dt-container">
        <div class="dt-loc">
            <span class="dt-loc__label">Lokasi</span>
            <label><span class="dt-sr">Kabupaten</span><select disabled><option>Kabupaten Jember</option></select></label>
            <label><span class="dt-sr">Kecamatan</span><select data-dt-kec></select></label>
            <label><span class="dt-sr">Desa / Kelurahan</span><select data-dt-desa></select></label>
        </div>
        <p class="dt-loc__note" data-dt-locnote hidden>Daftar wilayah dan kode adm4 belum dikonfigurasi (<code>config/public.php</code> → <code>regions</code>). Prakiraan tidak ditampilkan sampai kode wilayah resmi dimasukkan.</p>
    </div>
</header>
