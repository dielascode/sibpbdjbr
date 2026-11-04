<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pusdalops</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        
        /* Styling Kop Surat */
        .kop-surat { text-align: center; border-bottom: 3px solid black; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat h2, .kop-surat h3 { margin: 2px 0; }
        .kop-surat p { margin: 2px 0; font-size: 10px; }
        
        /* Styling Tabel */
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <!-- Kop Surat Resmi -->
    <div class="kop-surat">
        <h3>PEMERINTAH KABUPATEN JEMBER</h3>
        <h2>BADAN PENANGGULANGAN BENCANA DAERAH (BPBD)</h2>
        <p>Jl. Danau Toba No.16, Sumbersari, Kabupaten Jember, Jawa Timur</p>
    </div>

    <h3 style="text-align: center;">REKAPITULASI KEJADIAN BENCANA (PUSDALOPS)</h3>

    <!-- Tabel Data Laporan -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Kejadian</th>
                <th>Jenis Bencana</th>
                <th>Kecamatan</th>
                <th>Dampak</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporan as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->tanggal_kejadian }}</td>
                <td>{{ $item->jenis_bencana }}</td>
                <td>{{ $item->kecamatan }}</td>
                <td>{{ $item->dampak }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">Tidak ada data pada rentang tanggal tersebut.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>