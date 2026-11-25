<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Stok Barang - BPBD Kabupaten Jember</title>
    <style>
        @page {
            margin: 1.2cm 1.4cm 1.7cm 1.4cm;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1f2937;
            margin: 0;
            padding: 0;
        }

        /* Kop Surat Resmi BPBD Kab. Jember */
        .kop-wrapper {
            width: 100%;
            margin-bottom: 12px;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }
        .kop-table td {
            border: 0;
            padding: 0 0 8px 0;
            vertical-align: middle;
        }
        .kop-logo {
            width: 85px;
            text-align: center;
        }
        .kop-logo img {
            height: 66px;
            width: auto;
            display: block;
            margin: 0 auto;
        }
        .kop-text {
            text-align: center;
            font-family: "Times New Roman", DejaVu Serif, serif;
            color: #000000;
            line-height: 1.25;
            padding: 0 6px 8px 6px;
        }
        .kop-line-1 {
            font-size: 17px;
            font-weight: bold;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }
        .kop-line-2 {
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 2px;
        }
        .kop-line-3 {
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 2px;
        }
        .kop-line-thick {
            border-top: 2.5px solid #000000;
            width: 100%;
        }
        .kop-line-thin {
            border-top: 1px solid #000000;
            width: 100%;
            margin-top: 2px;
        }

        /* Judul Dokumen */
        .doc-title {
            text-align: center;
            font-family: "Times New Roman", DejaVu Serif, serif;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            color: #000000;
            line-height: 1.35;
            margin: 12px 0 14px 0;
        }

        /* Tabel Metadata */
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .meta {
            margin-bottom: 12px;
        }
        .meta td {
            padding: 2.5px 0;
            border: 0;
            font-size: 10px;
            vertical-align: top;
        }

        /* Tabel Data Utama */
        .data thead {
            display: table-header-group;
        }
        .data tr {
            page-break-inside: avoid;
        }
        .data th, .data td {
            border: 1px solid #9ca3af;
            padding: 6px 8px;
            text-align: center;
            vertical-align: middle;
        }
        .data th {
            background: #e5e7eb;
            font-weight: bold;
            color: #111827;
        }
        .unit {
            color: #4b5563;
            font-weight: normal;
        }
        .badge {
            padding: 2px 7px;
            border-radius: 8px;
            font-size: 9px;
            font-weight: bold;
            display: inline-block;
        }
        .b-green  { background: #dcfce7; color: #15803d; }
        .b-red    { background: #fee2e2; color: #b91c1c; }
        .b-gray   { background: #f3f4f6; color: #374151; }
        .b-orange { background: #ffedd5; color: #c2410c; }

        /* Tanda Tangan & Footer Bawah */
        .footer {
            margin-top: 24px;
            page-break-inside: avoid;
            clear: both;
        }
        .ttd {
            width: 220px;
            float: right;
            text-align: center;
            font-size: 10px;
            line-height: 1.4;
        }
        .page-footer {
            position: fixed;
            bottom: -1.1cm;
            left: 0;
            right: 0;
            border-top: 1px solid #111827;
            padding-top: 4px;
            font-family: "Times New Roman", DejaVu Serif, serif;
            font-size: 9px;
            text-align: right;
            color: #111827;
        }
        .page-badge {
            background-color: #b91c1c;
            color: #ffffff;
            font-family: DejaVu Sans, sans-serif;
            font-weight: bold;
            padding: 2px 14px;
            margin-left: 6px;
        }
    </style>
</head>
<body>

    @php
        /**
         * Memuat file logo asli dari folder public/images/ dan memangkas
         * tepi putih berlebih secara otomatis agar ukuran kedua logo seimbang.
         */
        $loadRealLogo = function (array $filenames): ?string {
            foreach ($filenames as $file) {
                $fullPath = public_path('images/' . $file);
                if (!file_exists($fullPath)) {
                    continue;
                }

                $raw = file_get_contents($fullPath);
                if ($raw === false) {
                    continue;
                }

                if (function_exists('imagecreatefromstring') && function_exists('imagecropauto')) {
                    $img = @imagecreatefromstring($raw);
                    if ($img !== false) {
                        $cropped = @imagecropauto($img, IMG_CROP_WHITE);
                        if ($cropped !== false) {
                            imagedestroy($img);
                            $img = $cropped;
                        }
                        imagesavealpha($img, true);
                        ob_start();
                        imagepng($img);
                        $png = ob_get_clean();
                        imagedestroy($img);

                        if ($png !== false) {
                            return 'data:image/png;base64,' . base64_encode($png);
                        }
                    }
                }

                $ext  = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
                $mime = $ext === 'jpg' ? 'jpeg' : $ext;
                return 'data:image/' . $mime . ';base64,' . base64_encode($raw);
            }

            return null;
        };

        $logoJemberSrc = $loadRealLogo(['logo-jember.png', 'logo-jember.jpg', 'logo-jember.jpeg']);
        $logoBpbdSrc   = $loadRealLogo(['logo-bpbd.png', 'logo-bpbd.jpg', 'logo-bpbd.jpeg']);
    @endphp

    {{-- KOP SURAT RESMI BPBD KABUPATEN JEMBER --}}
    <div class="kop-wrapper">
        <table class="kop-table">
            <tr>
                <td class="kop-logo">
                    @if ($logoJemberSrc)
                        <img src="{{ $logoJemberSrc }}" alt="Logo Pemerintah Kabupaten Jember">
                    @endif
                </td>
                <td class="kop-text">
                    <div class="kop-line-1">PEMERINTAH KABUPATEN JEMBER</div>
                    <div class="kop-line-2">BADAN PENANGGULANGAN BENCANA DAERAH KAB. JEMBER</div>
                    <div class="kop-line-3">PUSDALOPS &ndash; PB (0331) 322965, FAX (0331) 321111</div>
                </td>
                <td class="kop-logo">
                    @if ($logoBpbdSrc)
                        <img src="{{ $logoBpbdSrc }}" alt="Logo BPBD Kabupaten Jember">
                    @endif
                </td>
            </tr>
        </table>
        <div class="kop-line-thick"></div>
        <div class="kop-line-thin"></div>
    </div>

    {{-- JUDUL LAPORAN --}}
    <div class="doc-title">
        <div>LAPORAN STOK BARANG</div>
        <div>{{ strtoupper($printedAt->translatedFormat('F Y')) }}</div>
    </div>

    {{-- METADATA --}}
    <table class="meta">
        <tr>
            <td width="95">Tanggal Cetak</td>
            <td width="40%">: {{ $printedAt->format('d-m-Y H:i') }}</td>
            <td width="95">Periode</td>
            <td>: {{ $filters['period'] ?? 'Semua Periode' }}</td>
        </tr>
        <tr>
            <td>Dicetak Oleh</td>
            <td>: {{ $printedBy }}</td>
            <td>Filter Status</td>
            <td>: {{ $filters['status'] ?? 'Semua Status' }}</td>
        </tr>
        <tr>
            <td>Total Barang</td>
            <td>: {{ $stocks->count() }}</td>
            <td>Filter Gudang</td>
            <td>: {{ $filters['storage'] ?? 'Semua Gudang' }}</td>
        </tr>
        <tr>
            <td>Pencarian</td>
            <td colspan="3">: {{ $filters['search'] ?: '-' }}</td>
        </tr>
    </table>

    {{-- TABEL DATA STOK --}}
    <table class="data">
        <thead>
            <tr>
                <th width="30">No</th>
                <th>Barang</th>
                <th>Total Batch</th>
                <th>Total Qty Masuk</th>
                <th>Stok Tersedia</th>
                <th>Expired Terdekat</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($stocks as $i => $stock)
                @php
                    $unitName = $stock->item?->unit?->name ?? '';

                    if ($stock->total_stock <= 0)        { [$label, $cls] = ['Habis', 'b-gray']; }
                    elseif ($stock->expired_batch > 0)   { [$label, $cls] = ['Expired', 'b-red']; }
                    elseif ($stock->near_batch > 0)      { [$label, $cls] = ['Hampir Expired', 'b-orange']; }
                    else                                 { [$label, $cls] = ['Tersedia', 'b-green']; }
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $stock->item->name ?? '-' }}</td>
                    <td>{{ number_format($stock->total_batch) }} batch</td>
                    <td>
                        {{ number_format($stock->total_qty_in) }}
                        @if ($unitName)
                            <span class="unit">{{ $unitName }}</span>
                        @endif
                    </td>
                    <td>
                        <strong>{{ number_format($stock->total_stock) }}</strong>
                        @if ($unitName)
                            <span class="unit">{{ $unitName }}</span>
                        @endif
                    </td>
                    <td>
                        {{ $stock->nearest_expiry ? \Carbon\Carbon::parse($stock->nearest_expiry)->format('d-m-Y') : '-' }}
                    </td>
                    <td><span class="badge {{ $cls }}">{{ $label }}</span></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Tidak ada data stok barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- TANDA TANGAN --}}
    <div class="footer">
        <div class="ttd">
            Jember, {{ $printedAt->format('d-m-Y') }}<br>
            Mengetahui,<br><br><br><br>
            ( ______________________ )
        </div>
    </div>

    {{-- FOOTER BAWAH DOKUMEN --}}
    <div class="page-footer">
        Rekapitulasi Laporan Stok Barang | <strong>PUSDALOPS-PB BPBD Kab. Jember</strong>
        <span class="page-badge">1</span>
    </div>

</body>
</html>