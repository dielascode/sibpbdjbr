@php
    $wxMode = config('public.data_mode', 'simulation');
    $wxAdm4 = config('public.weather_adm4');
@endphp
<section class="ps-wx" aria-labelledby="ps-wx-title" data-ps-wx
         data-mode="{{ $wxMode }}"
         data-engine="{{ asset('js/weather-engine.js') }}"
         data-endpoint="{{ $wxAdm4 ? url('/api/v1/public/weather/forecast').'?adm4='.urlencode($wxAdm4) : '' }}">
    <div class="ps-container">
        <div class="ps-wx__stage">
            <div class="ps-wx__text">
                <span class="ps-wx__eyebrow">Weather Monitoring</span>
                <h2 class="ps-wx__title" id="ps-wx-title">Informasi Cuaca &amp; Peringatan Dini</h2>
                <p class="ps-wx__desc">Pantau prakiraan cuaca dan informasi peringatan dini untuk membantu masyarakat meningkatkan kewaspadaan terhadap potensi kondisi cuaca ekstrem di Kabupaten Jember.</p>
                <span class="ps-wx__loc">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>
                    Kabupaten Jember, Jawa Timur
                </span>
                <div><a href="{{ url('/data#prakiraan-cuaca') }}" class="ps-cta-link" style="background:#f59e0b;color:#0b132b">Lihat Informasi Cuaca
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
            </div>

            <div class="ps-wx__scene">
                <canvas class="ps-wx__canvas" data-wx-canvas aria-hidden="true"></canvas>
                <span class="ps-wx__sim" data-wx-sim hidden>SIMULASI UI — BUKAN DATA AKTUAL BMKG</span>
                <div class="ps-wx__now" aria-live="polite" data-wx-now><div class="ps-wx__cond">Memuat prakiraan…</div></div>
            </div>
        </div>

        <div class="ps-wx__metrics" role="list">
            <div class="ps-wx__metric" role="listitem"><small>Kelembapan</small><strong data-wx="hu">—</strong></div>
            <div class="ps-wx__metric" role="listitem"><small>Kecepatan angin</small><strong data-wx="ws">—</strong></div>
            <div class="ps-wx__metric" role="listitem"><small>Arah angin</small><strong data-wx="wd">—</strong></div>
            <div class="ps-wx__metric" role="listitem"><small>Tutupan awan</small><strong data-wx="tcc">—</strong></div>
            <div class="ps-wx__metric" role="listitem"><small>Waktu prakiraan</small><div class="ps-wx__slots" data-wx-slots style="margin-top:2px"></div></div>
            <div class="ps-wx__metric" role="listitem"><small>Sumber</small><strong>BMKG</strong></div>
        </div>
        <p class="ps-wx__note" data-wx-note>Data bersumber dari BMKG (Badan Meteorologi, Klimatologi, dan Geofisika).</p>
    </div>
</section>
