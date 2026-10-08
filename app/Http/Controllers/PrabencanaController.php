<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PrabencanaController extends Controller
{
    public function index()
    {
        // 1. Data Dummy Statistik Utama
        $stats = [
            'unit_terbina' => ['total' => 196, 'target' => '240 unit', 'persentase' => '81.6%'],
            'perlu_pembaruan' => ['total' => 17, 'keterangan' => 'SK / SOP kedaluwarsa (>12 bln)'],
            'kegiatan' => ['total' => 84, 'keterangan' => 'Terjadwal di 31 Kecamatan + 12 Bulan ini'],
        ];

        // 2. Data Dummy Program Prabencana
        $programs = [
            [
                'singkatan' => 'DESTANA',
                'kepanjangan' => 'Desa Tangguh Bencana',
                'target' => '62 desa',
                'deskripsi' => 'Pembentukan relawan desa, peta rawan banjir/longsor mikro, serta alokasi dana darurat APBDes.',
                'icon' => 'home' // Anda bisa sesuaikan iconnya nanti
            ],
            [
                'singkatan' => 'KENCANA',
                'kepanjangan' => 'Kecamatan Tangguh Bencana',
                'target' => '12 kec.',
                'deskripsi' => 'Integrasi koordinasi pos komando lintas sektor, radio medevac, dan pemetaan jalur logistik utama.',
                'icon' => 'map'
            ],
            [
                'singkatan' => 'PESTANA',
                'kepanjangan' => 'Pesantren Tangguh Bencana',
                'target' => '28 pesantren',
                'deskripsi' => 'Edukasi proteksi kebakaran asrama santri, manajemen sanitasi darurat, dan simulasi evakuasi massal.',
                'icon' => 'building'
            ],
            [
                'singkatan' => 'SPAB',
                'kepanjangan' => 'Satuan Pendidikan Aman Bencana',
                'target' => '94 sekolah',
                'deskripsi' => 'Kurikulum muatan lokal kesiapsiagaan, instalasi denah evakuasi gedung sekolah, & pembentukan SSB.',
                'icon' => 'academic-cap'
            ]
        ];

        // 3. Data Dummy Agenda Terdekat
        $agendas = [
            [
                'judul' => 'Simulasi SPAB • SMPN 2 Panti',
                'waktu_hari' => '2 HARI',
                'tanggal' => '2 Okt 2026',
                'jam' => '08:00 WIB',
                'lokasi' => 'Kec. Panti (Zona Rawan Longsor Argopuro)',
                'peserta' => '450 Siswa & Guru',
                'fasilitator' => 'Siti Nurhayati',
                'is_simulasi' => true
            ],
            [
                'judul' => 'Pelatihan DESTANA • Wonoasri',
                'waktu_hari' => '5 HARI LAGI',
                'tanggal' => '5 Okt 2026',
                'jam' => '09:00 WIB',
                'lokasi' => 'Balai Desa Wonoasri, Kec. Tempurejo',
                'peserta' => 'Pembentukan FPRB Desa',
                'fasilitator' => 'Modul Penyusunan Renkon',
                'is_simulasi' => false
            ],
            [
                'judul' => 'Workshop Mitigasi PESTANA • Ponpes Al-Qodiri',
                'waktu_hari' => '12 HARI LAGI',
                'tanggal' => '12 Okt 2026',
                'jam' => '13:00 WIB',
                'lokasi' => 'Kec. Patrang',
                'peserta' => 'Uji Sirene Kebakaran',
                'fasilitator' => 'Jalur Evakuasi 2 Asrama',
                'is_simulasi' => false
            ]
        ];

        return view('pages.prabencana.index', compact('stats', 'programs', 'agendas'));
    }
}