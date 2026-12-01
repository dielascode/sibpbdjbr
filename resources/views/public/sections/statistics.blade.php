<section class="ps-stats" id="ps-stats-section" aria-labelledby="ps-stats-title">
    <div class="ps-container">

        <div class="ps-stats-header ps-reveal">
            <p class="ps-stats-eyebrow">Data &amp; Fakta</p>
            <h2 class="ps-stats-title" id="ps-stats-title">
                Statistik Penanggulangan Bencana Kabupaten Jember
            </h2>
        </div>

        <div class="ps-stats-grid">

            <!-- KEJADIAN BENCANA -->
            <div class="ps-stat-card ps-reveal" data-delay="0">
                <p class="ps-stat-number" data-target="{{ (int) ($totalKejadian ?? 0) }}">0</p>
                <p class="ps-stat-label">Kejadian Bencana</p>
                <p class="ps-stat-sub">Jumlah seluruh kejadian</p>
            </div>

            <!-- KORBAN -->
            <div class="ps-stat-card ps-reveal" data-delay="80">
                <p class="ps-stat-number" data-target="{{ (int) ($korban ?? 0) }}">0</p>
                <p class="ps-stat-label">Korban</p>
                <p class="ps-stat-sub">Jumlah total korban kejadian</p>
            </div>

            <!-- DESTANA -->
            <div class="ps-stat-card ps-reveal" data-delay="160">
                <p class="ps-stat-number" data-target="{{ (int) ($totalDestana ?? 0) }}">0</p>
                <p class="ps-stat-label">Destana</p>
                <p class="ps-stat-sub">Desa tangguh bencana</p>
            </div>

            <!-- SPAB -->
            <div class="ps-stat-card ps-reveal" data-delay="240">
                <p class="ps-stat-number" data-target="{{ (int) ($totalSpab ?? 0) }}">0</p>
                <p class="ps-stat-label">SPAB</p>
                <p class="ps-stat-sub">Satuan pendidikan aman bencana</p>
            </div>

        </div>
    </div>
</section>