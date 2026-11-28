<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Kejadian Pusdalops BPBD Kabupaten Jember</title>
    <style>
        @page {
            margin: 22px 24px;
        }

        body {
            color: #1f2937;
            font-family: DejaVu Sans, sans-serif;
            font-size: 8.5px;
            line-height: 1.4;
        }

        h1, h2, h3, p {
            margin: 0;
        }

        .kop {
            border-bottom: 3px double #111827;
            margin-bottom: 12px;
            padding-bottom: 8px;
            text-align: center;
        }

        .kop .gov {
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .kop .agency {
            color: #0f172a;
            font-size: 15px;
            font-weight: bold;
            margin: 2px 0;
        }

        .kop .unit {
            color: #b45309;
            font-size: 10px;
            font-weight: bold;
        }

        .kop .address {
            color: #4b5563;
            font-size: 8px;
            margin-top: 2px;
        }

        .title-box {
            margin-bottom: 10px;
            text-align: center;
        }

        .title-box h2 {
            font-size: 12px;
            text-decoration: underline;
        }

        .meta-bar {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            margin-bottom: 10px;
            padding: 6px 8px;
        }

        .meta-bar table,
        .summary-table {
            border: none;
            margin: 0;
            width: 100%;
        }

        .meta-bar td {
            border: none;
            padding: 1px 0;
        }

        .summary-table {
            margin-bottom: 12px;
        }

        .summary-table td {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: center;
            width: 25%;
        }

        .summary-num {
            color: #0f172a;
            display: block;
            font-size: 13px;
            font-weight: bold;
        }

        .summary-lbl {
            color: #475569;
            font-size: 7.5px;
            text-transform: uppercase;
        }

        .incident {
            border: 1px solid #94a3b8;
            margin-bottom: 14px;
            padding: 8px;
        }

        .incident-header {
            background: #1e293b;
            color: #ffffff;
            margin: -8px -8px 8px;
            padding: 6px 8px;
        }

        .incident-header table {
            border: none;
            margin: 0;
            width: 100%;
        }

        .incident-header td {
            border: none;
            color: #ffffff;
            padding: 0;
            vertical-align: middle;
        }

        .incident-header h3 {
            font-size: 10.5px;
        }

        .incident-sub {
            color: #cbd5e1;
            font-size: 8px;
            margin-top: 2px;
        }

        .badge {
            border-radius: 3px;
            display: inline-block;
            font-size: 7.5px;
            font-weight: bold;
            padding: 2px 6px;
            text-transform: uppercase;
        }

        .badge-approved {
            background: #dcfce7;
            color: #166534;
        }

        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .section-title {
            background: #e2e8f0;
            color: #0f172a;
            font-size: 8.5px;
            font-weight: bold;
            margin: 8px 0 4px;
            padding: 3px 6px;
        }

        table.data-table {
            border-collapse: collapse;
            margin-bottom: 6px;
            width: 100%;
        }

        table.data-table th,
        table.data-table td {
            border: 1px solid #cbd5e1;
            padding: 4px 5px;
            text-align: left;
            vertical-align: top;
        }

        table.data-table th {
            background: #f1f5f9;
            color: #1e293b;
            font-weight: bold;
        }

        .label {
            background: #f8fafc;
            color: #334155;
            font-weight: bold;
            width: 15%;
        }

        .empty {
            color: #64748b;
            font-style: italic;
            margin: 2px 0 6px;
        }

        .doc-list {
            margin: 2px 0 4px 16px;
            padding: 0;
        }

        .keep-together {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
    <div class="kop">
        <p class="gov">PEMERINTAH KABUPATEN JEMBER</p>
        <h1 class="agency">BADAN PENANGGULANGAN BENCANA DAERAH (BPBD)</h1>
        <p class="unit">PUSAT PENGENDALIAN OPERASI PENANGGULANGAN BENCANA (PUSDALOPS-PB)</p>
        <p class="address">Jl. Danau Toba No. 16, Lingkungan Panji, Tegalgede, Kec. Sumbersari, Kabupaten Jember, Jawa Timur</p>
    </div>

    <div class="title-box">
        <h2>LAPORAN REKAPITULASI DATA KEJADIAN BENCANA</h2>
    </div>

    <div class="meta-bar">
        <table>
            <tr>
                <td>
                    <strong>Periode Data:</strong>
                    {{ !empty($filters['start_date']) ? \Carbon\Carbon::parse($filters['start_date'])->format('d/m/Y') : 'Awal Pencatatan' }}
                    s.d.
                    {{ !empty($filters['end_date']) ? \Carbon\Carbon::parse($filters['end_date'])->format('d/m/Y') : 'Sekarang' }}
                    @foreach ($filterLabels as $label => $value)
                        &nbsp;|&nbsp; <strong>{{ $label }}:</strong> {{ $value }}
                    @endforeach
                </td>
                <td style="text-align: right; white-space: nowrap;">
                    <strong>Dicetak:</strong> {{ now()->format('d/m/Y H:i') }} WIB
                </td>
            </tr>
        </table>
    </div>

    @if(isset($summary))
        <table class="summary-table">
            <tr>
                <td>
                    <span class="summary-num">{{ number_format($summary['total_incidents']) }}</span>
                    <span class="summary-lbl">Total Kejadian</span>
                </td>
                <td>
                    <span class="summary-num">{{ number_format($summary['damaged_houses']) }}</span>
                    <span class="summary-lbl">Unit Rumah Rusak</span>
                </td>
                <td>
                    <span class="summary-num">{{ number_format($summary['affected_people']) }}</span>
                    <span class="summary-lbl">Jiwa Terdampak</span>
                </td>
                <td>
                    <span class="summary-num">{{ number_format($summary['total_victims']) }}</span>
                    <span class="summary-lbl">Total Korban (Luka/Meninggal/Hilang)</span>
                </td>
            </tr>
        </table>
    @endif

    @php
        $validationStatusLabels = [
            'pending' => 'Menunggu Verifikasi',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
        ];
    @endphp

    @forelse ($laporan as $index => $item)
        <section class="incident">
            <div class="incident-header">
                <table>
                    <tr>
                        <td>
                            <h3>{{ $index + 1 }}. {{ $item->incident?->name ?? 'Jenis insiden tidak tersedia' }}</h3>
                            <p class="incident-sub">
                                Kategori: {{ $item->event?->name ?? '-' }} &nbsp;|&nbsp;
                                Tanggal Kejadian: {{ $item->date ? \Carbon\Carbon::parse($item->date)->format('d/m/Y') : '-' }}
                            </p>
                        </td>
                        <td style="text-align: right;">
                            @php
                                $statusClass = match ($item->validation_status) {
                                    'approved' => 'badge-approved',
                                    'rejected' => 'badge-rejected',
                                    default => 'badge-pending',
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">
                                {{ $validationStatusLabels[$item->validation_status] ?? 'Belum Diverifikasi' }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="keep-together">
                <h3 class="section-title">A. Informasi Kejadian dan Lokasi</h3>
                <table class="data-table">
                    <tbody>
                        <tr>
                            <td class="label">Lokasi kejadian</td>
                            <td>{{ $item->spot?->name ?? '-' }}</td>
                            <td class="label">Kecamatan</td>
                            <td>{{ $item->subdistrict?->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Desa / Kelurahan</td>
                            <td>{{ $item->village?->name ?? '-' }}</td>
                            <td class="label">Dusun</td>
                            <td>{{ $item->hamlet ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Alamat / Jalan</td>
                            <td>{{ $item->street ?: '-' }}</td>
                            <td class="label">RT / RW</td>
                            <td>{{ $item->rt ?: '-' }} / {{ $item->rw ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Koordinat GPS</td>
                            <td>{{ ($item->latitude && $item->longitude) ? $item->latitude . ', ' . $item->longitude : '-' }}</td>
                            <td class="label">Petugas Pelapor</td>
                            <td>{{ $item->user?->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Kronologi / Deskripsi</td>
                            <td colspan="3">{{ $item->desc ?: '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="keep-together">
                <h3 class="section-title">B. Dampak Kerusakan Rumah &amp; Korban Jiwa</h3>
                @if ($item->houseImpact)
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Rusak Ringan</th>
                                <th>Rusak Sedang</th>
                                <th>Rusak Berat</th>
                                <th>Keterangan Kerusakan Rumah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $item->houseImpact->light_damaged }} unit</td>
                                <td>{{ $item->houseImpact->medium_damaged }} unit</td>
                                <td>{{ $item->houseImpact->heavy_damaged }} unit</td>
                                <td>{{ $item->houseImpact->desc ?: '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                @else
                    <p class="empty">Tidak ada catatan kerusakan rumah.</p>
                @endif

                @if ($item->victim)
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Korban Luka-luka</th>
                                <th>Korban Meninggal Dunia</th>
                                <th>Korban Hilang</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $item->victim->wound }} orang</td>
                                <td>{{ $item->victim->died }} orang</td>
                                <td>{{ $item->victim->missing }} orang</td>
                            </tr>
                        </tbody>
                    </table>
                @else
                    <p class="empty">Tidak ada catatan korban jiwa.</p>
                @endif
            </div>

            <div class="keep-together">
                <h3 class="section-title">C. Dampak Penduduk &amp; Kelompok Rentan</h3>
                @if ($item->populationImpact)
                    <table class="data-table">
                        <tbody>
                            <tr>
                                <td class="label">KK Terdampak</td>
                                <td>{{ $item->populationImpact->affected_kk }} KK</td>
                                <td class="label">Jiwa Terdampak</td>
                                <td>{{ $item->populationImpact->affected_people }} jiwa</td>
                                <td class="label">KK Berisiko</td>
                                <td>{{ $item->populationImpact->risk_kk }} KK</td>
                            </tr>
                            <tr>
                                <td class="label">Lansia</td>
                                <td>{{ $item->populationImpact->elderly }} jiwa</td>
                                <td class="label">Balita</td>
                                <td>{{ $item->populationImpact->toddler }} jiwa</td>
                                <td class="label">Ibu Hamil</td>
                                <td>{{ $item->populationImpact->pregnant }} jiwa</td>
                            </tr>
                            <tr>
                                <td class="label">KK Mengungsi</td>
                                <td>{{ $item->populationImpact->evacuated_kk }} KK</td>
                                <td class="label">Jiwa Mengungsi</td>
                                <td>{{ $item->populationImpact->evacuated_people }} jiwa</td>
                                <td class="label">KK / Jiwa Tertangani</td>
                                <td>{{ $item->populationImpact->handled_kk }} KK / {{ $item->populationImpact->handled_people }} jiwa</td>
                            </tr>
                        </tbody>
                    </table>
                @else
                    <p class="empty">Tidak ada catatan dampak penduduk.</p>
                @endif
            </div>

            @if ($item->infrastructureImpacts->isNotEmpty())
                <div class="keep-together">
                    <h3 class="section-title">D. Dampak Infrastruktur</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Infrastruktur</th>
                                <th>Jumlah</th>
                                <th>Luas</th>
                                <th>Rusak Ringan</th>
                                <th>Rusak Sedang</th>
                                <th>Rusak Berat</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($item->infrastructureImpacts as $impact)
                                <tr>
                                    <td>{{ $impact->infrastructure?->name ?? '-' }}</td>
                                    <td>{{ $impact->qty }}</td>
                                    <td>{{ $impact->wide ?? '-' }}</td>
                                    <td>{{ $impact->light_damaged }}</td>
                                    <td>{{ $impact->medium_damaged }}</td>
                                    <td>{{ $impact->heavy_damaged }}</td>
                                    <td>{{ $impact->desc ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if ($item->otherImpacts->isNotEmpty())
                <div class="keep-together">
                    <h3 class="section-title">E. Dampak Lainnya</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Objek Dampak</th>
                                <th>Jumlah</th>
                                <th>Satuan</th>
                                <th>Luas</th>
                                <th>Rusak Ringan</th>
                                <th>Rusak Sedang</th>
                                <th>Rusak Berat</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($item->otherImpacts as $impact)
                                <tr>
                                    <td>{{ $impact->name }}</td>
                                    <td>{{ $impact->qty }}</td>
                                    <td>{{ $impact->unit }}</td>
                                    <td>{{ $impact->wide ?? '-' }}</td>
                                    <td>{{ $impact->light_damaged }}</td>
                                    <td>{{ $impact->medium_damaged }}</td>
                                    <td>{{ $impact->heavy_damaged }}</td>
                                    <td>{{ $impact->desc ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <div class="keep-together">
                <h3 class="section-title">F. Riwayat Penanganan &amp; Dokumentasi</h3>
                @if ($item->handlingHistories->isNotEmpty())
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 15%;">Tanggal</th>
                                <th style="width: 35%;">Tindakan Penanganan</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($item->handlingHistories as $history)
                                <tr>
                                    <td>{{ $history->date ? \Carbon\Carbon::parse($history->date)->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $history->action ?: '-' }}</td>
                                    <td>{{ $history->desc ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="empty">Belum ada riwayat penanganan.</p>
                @endif

                @if ($item->incidentDocs->isNotEmpty())
                    <ul class="doc-list">
                        @foreach ($item->incidentDocs as $document)
                            <li>{{ basename($document->file_path) }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>
    @empty
        <div style="border: 1px dashed #94a3b8; padding: 24px; text-align: center;">
            <p class="empty" style="font-size: 10px;">Tidak ditemukan data kejadian yang sesuai dengan kriteria filter yang dipilih.</p>
        </div>
    @endforelse
</body>
</html>