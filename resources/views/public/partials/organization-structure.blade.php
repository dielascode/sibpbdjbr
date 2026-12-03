<section id="struktur-organisasi" class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
    <!-- Header Section -->
    <div class="mb-3 flex items-center gap-3">
        <span class="text-xs font-extrabold tracking-widest text-amber-600">05</span>
        <span class="h-[2px] w-8 bg-amber-500"></span>
        <span class="text-xs font-bold uppercase tracking-widest text-slate-500">MANDAT DAN ORGANISASI</span>
    </div>
    <h2 class="mb-8 text-3xl font-extrabold tracking-tight text-[#0B172A] sm:text-4xl">
        Struktur Organisasi
    </h2>

    <!-- Subheader & Kontrol Zoom -->
    <div class="mb-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <p class="text-sm text-slate-500">
            Geser bagan atau gunakan kontrol zoom pada layar kecil.
        </p>

        <div class="inline-flex items-center gap-1.5 self-start sm:self-auto">
            <button type="button" id="orgZoomOut" aria-label="Perkecil bagan"
                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white font-semibold text-slate-700 shadow-xs hover:bg-slate-50">
                &minus;
            </button>
            <span id="orgZoomLevel"
                  class="flex h-9 min-w-[4.5rem] items-center justify-center rounded-lg border border-slate-200 bg-white px-3 text-xs font-bold text-slate-800 shadow-xs">
                100%
            </span>
            <button type="button" id="orgZoomIn" aria-label="Perbesar bagan"
                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white font-semibold text-slate-700 shadow-xs hover:bg-slate-50">
                +
            </button>
        </div>
    </div>

    <!-- Kanvas Bagan -->
    <div class="overflow-x-auto rounded-2xl border border-slate-200/80 bg-[#F8FAFC] p-6 sm:p-10">
        <div id="orgChartCanvas" class="mx-auto min-w-[760px] origin-top-left transition-transform duration-200">

            <!-- Tier 1: Kepala Badan -->
            @if ($headOfficial)
                <div class="flex flex-col items-center">
                    <div class="w-72 rounded-2xl bg-[#0B172A] px-6 py-5 text-center shadow-md">
                        <h3 class="text-base font-bold text-white">
                            {{ $headOfficial->unit_name }}
                        </h3>
                        <p class="mt-1 text-xs font-semibold text-amber-400">
                            [{{ $headOfficial->official_name }}]
                        </p>
                    </div>

                    @if ($divisionOfficials->isNotEmpty())
                        <!-- Garis Vertikal Turun dari Kepala Badan -->
                        <div class="h-7 w-0.5 bg-slate-400"></div>
                    @endif
                </div>
            @endif

            <!-- Tier 2: Sekretariat & Bidang -->
            @if ($divisionOfficials->isNotEmpty())
                <div class="grid grid-flow-col auto-cols-fr gap-4">
                    @foreach ($divisionOfficials as $division)
                        <div class="relative flex flex-col items-center pt-6">
                            <!-- Garis Horizontal Penghubung Antar Kolom -->
                            @if ($divisionOfficials->count() > 1)
                                <div class="absolute top-0 h-0.5 bg-slate-400
                                    {{ $loop->first ? 'left-1/2 right-0' : ($loop->last ? 'left-0 right-1/2' : 'left-0 right-0') }}">
                                </div>
                            @endif

                            <!-- Garis Vertikal Menuju Kotak Unit -->
                            <div class="absolute top-0 h-6 w-0.5 bg-slate-400"></div>

                            <!-- Kotak Unit -->
                            <div class="flex h-full w-full flex-col justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-white px-4 py-5 text-center shadow-2xs">
                                <h4 class="text-sm font-bold text-[#0B172A]">
                                    {{ $division->unit_name }}
                                </h4>
                                @if ($division->position_title)
                                    <p class="mt-1 text-xs leading-relaxed text-slate-600">
                                        {{ $division->position_title }}
                                    </p>
                                @endif
                                <p class="mt-1.5 text-xs font-medium text-slate-500">
                                    [{{ $division->official_name }}]
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('orgChartCanvas');
    const zoomLabel = document.getElementById('orgZoomLevel');
    const zoomInBtn = document.getElementById('orgZoomIn');
    const zoomOutBtn = document.getElementById('orgZoomOut');

    if (!canvas || !zoomLabel || !zoomInBtn || !zoomOutBtn) return;

    let scale = 100;
    const minScale = 70;
    const maxScale = 130;
    const step = 10;

    function updateZoom() {
        zoomLabel.textContent = scale + '%';
        canvas.style.transform = `scale(${scale / 100})`;
    }

    zoomInBtn.addEventListener('click', function () {
        if (scale < maxScale) {
            scale += step;
            updateZoom();
        }
    });

    zoomOutBtn.addEventListener('click', function () {
        if (scale > minScale) {
            scale -= step;
            updateZoom();
        }
    });
});
</script>
