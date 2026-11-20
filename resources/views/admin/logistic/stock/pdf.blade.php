<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Stok Barang</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { font-size: 10px; color: #1f2937; }
        h1 { font-size: 16px; margin: 0; }
        .sub { color: #6b7280; margin: 2px 0 10px; }
        .kop { border-bottom: 2px solid #111827; padding-bottom: 8px; margin-bottom: 10px; text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        .meta td { padding: 2px 0; border: 0; }
        .data th, .data td {
            border: 1px solid #9ca3af;
            padding: 6px 8px;
            text-align: center;
            vertical-align: middle;
        }
        .data th { background: #e5e7eb; font-weight: bold; }
        .unit { color: #4b5563; font-weight: normal; }
        .badge { padding: 2px 6px; border-radius: 8px; font-size: 9px; font-weight: bold; }
        .b-green  { background: #dcfce7; color: #15803d; }
        .b-red    { background: #fee2e2; color: #b91c1c; }
        .b-gray   { background: #f3f4f6; color: #374151; }
        .b-orange { background: #ffedd5; color: #c2410c; }
        .footer { margin-top: 24px; }
        .ttd { width: 220px; float: right; text-align: center; }
    </style>
</head>
<body>

    <div class="kop">
        <h1>LAPORAN STOK BARANG</h1>
        <div class="sub">SI-BPBD &mdash; Modul Logistik</div>
    </div>

    <table class="meta">
        <tr>
            <td width="110">Tanggal Cetak</td>
            <td>: {{ $printedAt->format('d-m-Y H:i') }}</td>
            <td width="110">Periode</td>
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

    <br>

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

    <div class="footer">
        <div class="ttd">
            Jember, {{ $printedAt->format('d-m-Y') }}<br>
            Mengetahui,<br><br><br><br>
            ( ______________________ )
        </div>
    </div>

</body>
</html>