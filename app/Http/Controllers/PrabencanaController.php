<?php

namespace App\Http\Controllers;

use App\Models\Destana;
use App\Models\Pestana;
use App\Models\Kencana;
use App\Models\Spab;

class PrabencanaController extends Controller
{
    public function index()
    {
        // ==========================================
        // TOTAL DATA SETIAP KATEGORI
        // ==========================================

        $totalDestana = Destana::count();
        $totalPestana = Pestana::count();
        $totalSpab = Spab::count();
        $totalKencana = Kencana::count();


        // ==========================================
        // 1. DATA DESTANA
        // ==========================================

        $destana = Destana::with('village')
            ->latest()
            ->take(10)
            ->get()
            ->map(fn ($d) => (object) [
                'pilar' => 'Destana',
                'warna' => 'blue',

                // Nama desa
                'nama' => $d->village?->name ?? '-',

                // Nama kepala desa / ketua
                'keterangan' => 'Ketua: ' . ($d->leader_name ?? '-'),

                // Lokasi desa
                'lokasi' => $d->village?->name ?? '-',

                // Nomor telepon
                'kontak' => $d->phone_number ?? '-',

                // Destana tidak memiliki kolom status
                'status' => '-',

                'tanggal' => $d->created_at,
                'url' => route('destana.index'),
            ]);


        // ==========================================
        // 2. DATA PESTANA
        // ==========================================

        $pestana = Pestana::with(['village', 'subdistrict'])
            ->latest()
            ->take(10)
            ->get()
            ->map(fn ($d) => (object) [
                'pilar' => 'Pestana',
                'warna' => 'green',

                // Nama pondok pesantren
                'nama' => $d->name ?? '-',

                // Alamat pesantren
                'keterangan' => $d->address ?? '-',

                // Lokasi desa dan kecamatan
                'lokasi' => $d->village?->name
                    ?? $d->subdistrict?->name
                    ?? '-',

                // Kontak pesantren
                'kontak' => $d->contact ?? '-',

                // Status pesantren
                'status' => $d->status ?? '-',

                'tanggal' => $d->created_at,
                'url' => route('pestana.index'),
            ]);


        // ==========================================
        // 3. DATA SPAB
        // ==========================================

        $spab = Spab::with(['village', 'subdistrict'])
            ->latest()
            ->take(10)
            ->get()
            ->map(fn ($d) => (object) [
                'pilar' => 'SPAB',
                'warna' => 'purple',

                // Nama sekolah / madrasah
                'nama' => $d->name ?? '-',

                // Jenjang dan lembaga
                'keterangan' => 'Jenjang: ' .
                    ($d->level_education ?? '-') .
                    ' | Lembaga: ' .
                    ($d->institution ?? '-'),

                // Lokasi sekolah
                'lokasi' => $d->village?->name
                    ?? $d->subdistrict?->name
                    ?? '-',

                // Belum terdapat kolom kontak pada model
                'kontak' => '-',

                // Status SPAB
                'status' => $d->status ?? '-',

                'tanggal' => $d->created_at,
                'url' => route('spab.index'),
            ]);


        // ==========================================
        // 4. DATA KENCANA
        // ==========================================

        $kencana = Kencana::with('subdistrict')
            ->latest()
            ->take(10)
            ->get()
            ->map(fn ($d) => (object) [
                'pilar' => 'Kencana',
                'warna' => 'orange',

                // Nama kegiatan
                'nama' => $d->activity_name ?? '-',

                // Deskripsi kegiatan
                'keterangan' => $d->desc ?? '-',

                // Lokasi kecamatan
                'lokasi' => 'Kecamatan ' .
                    ($d->subdistrict?->name ?? '-'),

                // Belum terdapat kolom kontak
                'kontak' => '-',

                // Kencana tidak memiliki kolom status
                'status' => '-',

                'tanggal' => $d->created_at,
                'url' => route('kencana.index'),
            ]);


        // ==========================================
        // GABUNGKAN SELURUH AKTIVITAS PRABENCANA
        // ==========================================

        $dataTerbaru = collect()
            ->concat($destana)
            ->concat($pestana)
            ->concat($spab)
            ->concat($kencana)
            ->sortByDesc('tanggal')
            ->take(5)
            ->values();


        // ==========================================
        // TAMPILKAN DASHBOARD
        // ==========================================

        return view('prabencana.index', compact(
            'totalDestana',
            'totalPestana',
            'totalSpab',
            'totalKencana',
            'dataTerbaru'
        ));
    }
}
