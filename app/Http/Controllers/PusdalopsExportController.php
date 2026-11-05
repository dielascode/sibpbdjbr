<?php

namespace App\Http\Controllers;

use App\Models\Pusdalops;
use Barryvdh\DomPDF\Facade\Pdf; // PASTIKAN nama Model ini benar (Sesuai dengan nama Model di folder app/Models milikmu)
use Illuminate\Http\Request;

class PusdalopsExportController extends Controller
{
    // 1. Menampilkan halaman web
    public function index()
    {
        return view('pages.export');
    }

    // 2. Memproses filter dan mengunduh PDF
    public function process(Request $request)
    {
        // Validasi Ketat (Strict Validation)
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'jenis_bencana' => 'nullable|string',
            'kecamatan' => 'nullable|string',
        ]);

        try {
            // Mulai membangun Query ke database
            $query = Pusdalops::query()
                ->whereBetween('tanggal_kejadian', [$request->start_date, $request->end_date]);

            // Jika user memilih jenis bencana tertentu (bukan "semua")
            if ($request->filled('jenis_bencana') && $request->jenis_bencana !== 'semua') {
                $query->where('jenis_bencana', $request->jenis_bencana);
            }

            // Jika user memilih kecamatan tertentu (bukan "semua")
            if ($request->filled('kecamatan') && $request->kecamatan !== 'semua') {
                $query->where('kecamatan', $request->kecamatan);
            }

            // Ambil datanya
            $dataLaporan = $query->get();

            // TITIK PERBAIKAN 2: PASTIKAN FILE CETAK PDF ADA DI DIREKTORI INI
            // File harus berada di: resources/views/exports/pusdalops-pdf.blade.php
            $pdf = Pdf::loadView('exports.pusdalops-pdf', [
                'laporan' => $dataLaporan,
            ])->setPaper('a4', 'portrait');

            // Nama file dinamis berdasarkan tanggal hari ini
            $fileName = 'Laporan_Pusdalops_'.date('d_M_Y').'.pdf';

            // Kembalikan file untuk diunduh otomatis
            return $pdf->download($fileName);

        } catch (\Exception $e) {
            // Jika terjadi eror (misal tabel tidak ditemukan), kembalikan ke halaman sebelumnya
            return back()->with('error', 'Gagal membuat PDF: '.$e->getMessage());
        }
    }
}
