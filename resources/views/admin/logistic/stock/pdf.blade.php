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
        .kop { border-bottom: 2px solid #111827; padding-bottom: 8px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        .meta td { padding: 2px 0; border: 0; }
        .data th, .data td { border: 1px solid #9ca3af; padding: 5px 6px; }
        .data th { background: #e5e7eb; text-align: left; }
        .center { text-align: center; }
        .right { text-align: right; }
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
                <th class="center" width="30">No</th>
                <th>Barang</th>
                <th class="center">Total Batch</th>
                <th class="right">Total Qty Masuk</th>
                <th class="right">Stok Tersedia</th>
                <th class="center">Expired Terdekat</th>
                <th class="center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($stocks as $i => $stock)
                @php
                    if ($stock->total_stock <= 0)        { [$label, $cls] = ['Habis', 'b-gray']; }
                    elseif ($stock->expired_batch > 0)   { [$label, $cls] = ['Expired', 'b-red']; }
                    elseif ($stock->near_batch > 0)      { [$label, $cls] = ['Hampir Expired', 'b-orange']; }
                    else                                 { [$label, $cls] = ['Tersedia', 'b-green']; }
                @endphp
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $stock->item->name ?? '-' }}</td>
                    <td class="center">{{ number_format($stock->total_batch) }}</td>
                    <td class="right">{{ number_format($stock->total_qty_in) }}</td>
                    <td class="right"><strong>{{ number_format($stock->total_stock) }}</strong></td>
                    <td class="center">
                        {{ $stock->nearest_expiry ? \Carbon\Carbon::parse($stock->nearest_expiry)->format('d-m-Y') : '-' }}
                    </td>
                    <td class="center"><span class="badge {{ $cls }}">{{ $label }}</span></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="center">Tidak ada data stok barang.</td>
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