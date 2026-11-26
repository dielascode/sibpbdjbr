<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Kejadian Pusdalops</title>
    <style>
        @page {
            margin: 24px;
        }

        body {
            color: #1f2937;
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
        }

        h1, h2, h3, p {
            margin: 0;
        }

        .header {
            border-bottom: 2px solid #111827;
            margin-bottom: 16px;
            padding-bottom: 10px;
            text-align: center;
        }

        .header h1 {
            font-size: 16px;
            margin-bottom: 4px;
        }

        .header p {
            font-size: 9px;
        }

        .report-heading {
            font-size: 13px;
            margin: 12px 0 6px;
            text-align: center;
        }

        .generated {
            color: #4b5563;
            margin-bottom: 12px;
            text-align: right;
        }

        .filters {
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            margin-bottom: 14px;
            padding: 7px;
        }

        .incident {
            border: 1px solid #9ca3af;
            margin-bottom: 14px;
            padding: 8px;
        }

        .incident-title {
            background: #e5e7eb;
            margin: -8px -8px 8px;
            padding: 7px 8px;
        }

        .incident-title h2 {
            font-size: 11px;
        }

        .section-title {
            background: #f3f4f6;
            font-size: 9px;
            margin: 8px 0 4px;
            padding: 4px;
        }

        table {
            border-collapse: collapse;
            margin-bottom: 6px;
            width: 100%;
        }

        th, td {
            border: 1px solid #9ca3af;
            padding: 4px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #e5e7eb;
        }

        .label {
            background: #f9fafb;
            font-weight: bold;
            width: 16%;
        }

        .empty {
            color: #6b7280;
            font-style: italic;
        }

        .keep-together {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>BADAN PENANGGULANGAN BENCANA DAERAH</h1>
        <p>PEMERINTAH KABUPATEN JEMBER</p>
    </div>

    <h2 class="report-heading">LAPORAN DATA KEJADIAN PUSDALOPS</h2>
    <p class="generated">Dicetak pada {{ now()->format('d/m/Y H:i') }}</p>

    <div class="filters">
        <strong>Filter laporan:</strong>
        Tanggal {{ $filters['start_date'] ?? 'awal' }} s.d. {{ $filters['end_date'] ?? 'sekarang' }}
        @foreach ($filterLabels as $label => $value)
            | {{ $label }}: {{ $value }}
        @endforeach
    </div>

    @forelse ($laporan as $index => $item)
        <section class="incident">
            <div class="incident-title">
                <h2>{{ $index + 1 }}. {{ $item->incident?->name ?? 'Jenis insiden tidak tersedia' }}</h2>
                <p>
                    {{ $item->event?->name ?? '-' }} |
                    {{ $item->date ? \Carbon\Carbon::parse($item->date)->format('d/m/Y') : '-' }} |
                    @php
                        $validationStatusLabels = [
                            'pending' => 'Menunggu Verifikasi',
                            'approved' => 'Disetujui',
                            'rejected' => 'Ditolak',
                        ];
                    @endphp

                    Status Validasi:
                    {{ $validationStatusLabels[$item->validation_status] ?? '-' }}
                </p>
            </div>

            <h3 class="section-title">Informasi Kejadian dan Lokasi</h3>
            <table>
                <tbody>
                    <tr>
                        <td class="label">Lokasi kejadian</td>
                        <td>{{ $item->spot?->name ?? '-' }}</td>
                        <td class="label">Kecamatan</td>
                        <td>{{ $item->subdistrict?->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Desa</td>
                        <td>{{ $item->village?->name ?? '-' }}</td>
                        <td class="label">Dusun</td>
                        <td>{{ $item->hamlet ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Jalan</td>
                        <td>{{ $item->street ?: '-' }}</td>
                        <td class="label">RT / RW</td>
                        <td>{{ $item->rt ?: '-' }} / {{ $item->rw ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Latitude</td>
                        <td>{{ $item->latitude ?: '-' }}</td>
                        <td class="label">Longitude</td>
                        <td>{{ $item->longitude ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Deskripsi kejadian</td>
                        <td colspan="3">{{ $item->desc ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Dicatat oleh</td>
                        <td colspan="3">{{ $item->user?->name ?? '-' }}</td>
                    </tr>
                </tbody>
            </table>

            <h3 class="section-title">Dampak Kerusakan Rumah</h3>
            @if ($item->houseImpact)
                <table>
                    <thead>
                        <tr>
                            <th>Rusak ringan</th>
                            <th>Rusak sedang</th>
                            <th>Rusak berat</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $item->houseImpact->light_damaged }}</td>
                            <td>{{ $item->houseImpact->medium_damaged }}</td>
                            <td>{{ $item->houseImpact->heavy_damaged }}</td>
                            <td>{{ $item->houseImpact->desc ?: '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            @else
                <p class="empty">Belum ada data dampak kerusakan rumah.</p>
            @endif

            <h3 class="section-title">Dampak Penduduk</h3>
            @if ($item->populationImpact)
                <table>
                    <tbody>
                        <tr>
                            <td class="label">KK terdampak</td>
                            <td>{{ $item->populationImpact->affected_kk }}</td>
                            <td class="label">Jiwa terdampak</td>
                            <td>{{ $item->populationImpact->affected_people }}</td>
                            <td class="label">KK berisiko</td>
                            <td>{{ $item->populationImpact->risk_kk }}</td>
                        </tr>
                        <tr>
                            <td class="label">Lansia</td>
                            <td>{{ $item->populationImpact->elderly }}</td>
                            <td class="label">Balita</td>
                            <td>{{ $item->populationImpact->toddler }}</td>
                            <td class="label">Ibu hamil</td>
                            <td>{{ $item->populationImpact->pregnant }}</td>
                        </tr>
                        <tr>
                            <td class="label">KK mengungsi</td>
                            <td>{{ $item->populationImpact->evacuated_kk }}</td>
                            <td class="label">Jiwa mengungsi</td>
                            <td>{{ $item->populationImpact->evacuated_people }}</td>
                            <td class="label">KK tertangani</td>
                            <td>{{ $item->populationImpact->handled_kk }}</td>
                        </tr>
                        <tr>
                            <td class="label">Jiwa tertangani</td>
                            <td colspan="5">{{ $item->populationImpact->handled_people }}</td>
                        </tr>
                    </tbody>
                </table>
            @else
                <p class="empty">Belum ada data dampak penduduk.</p>
            @endif

            <h3 class="section-title">Data Korban</h3>
            @if ($item->victim)
                <table>
                    <thead>
                        <tr>
                            <th>Luka-luka</th>
                            <th>Meninggal</th>
                            <th>Hilang</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $item->victim->wound }}</td>
                            <td>{{ $item->victim->died }}</td>
                            <td>{{ $item->victim->missing }}</td>
                        </tr>
                    </tbody>
                </table>
            @else
                <p class="empty">Belum ada data korban.</p>
            @endif

            <h3 class="section-title">Dampak Infrastruktur</h3>
            @if ($item->infrastructureImpacts->isNotEmpty())
                <table>
                    <thead>
                        <tr>
                            <th>Infrastruktur</th>
                            <th>Jumlah</th>
                            <th>Luas</th>
                            <th>Rusak ringan</th>
                            <th>Rusak sedang</th>
                            <th>Rusak berat</th>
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
            @else
                <p class="empty">Belum ada data dampak infrastruktur.</p>
            @endif

            <h3 class="section-title">Dampak Lainnya</h3>
            @if ($item->otherImpacts->isNotEmpty())
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Jumlah</th>
                            <th>Satuan</th>
                            <th>Luas</th>
                            <th>Rusak ringan</th>
                            <th>Rusak sedang</th>
                            <th>Rusak berat</th>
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
            @else
                <p class="empty">Belum ada data dampak lainnya.</p>
            @endif

            <h3 class="section-title">Riwayat Penanganan</h3>
            @if ($item->handlingHistories->isNotEmpty())
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Tindakan</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($item->handlingHistories as $history)
                            <tr>
                                <td>{{ $history->date ? \Carbon\Carbon::parse($history->date)->format('d/m/Y') : '-' }}</td>
                                <td>-</td>
                                <td>{{ $history->action ?: '-' }}</td>
                                <td>{{ $history->desc ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="empty">Belum ada riwayat penanganan.</p>
            @endif

            <h3 class="section-title">Dokumen Pendukung</h3>
            @if ($item->incidentDocs->isNotEmpty())
                <ul>
                    @foreach ($item->incidentDocs as $document)
                        <li>{{ basename($document->file_path) }}</li>
                    @endforeach
                </ul>
            @else
                <p class="empty">Belum ada dokumen pendukung.</p>
            @endif
        </section>
    @empty
        <p class="empty">Tidak ada data kejadian yang sesuai dengan filter.</p>
    @endforelse
</body>
</html>
