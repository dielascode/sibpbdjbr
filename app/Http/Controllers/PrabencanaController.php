<?php

namespace App\Http\Controllers;

use App\Models\Destana;
use App\Models\Pestana;
use App\Models\Kencana;
use App\Models\Spab;
use Illuminate\Http\Request;

class PrabencanaController extends Controller
{
    public function index()
    {
        $totalDestana = Destana::count();
        $totalPestana = Pestana::count();
        $totalSpab    = Spab::count();
        $totalKencana = Kencana::count();

        $destana = Destana::with('village')->latest()->take(5)->get()->map(fn ($d) => (object) [
            'pilar'      => 'Destana',
            'warna'      => 'blue',
            'nama'       => $d->village->name ?? '-',
            'keterangan' => 'Ketua: ' . ($d->head_name ?? '-'),
            'lokasi'     => 'Desa/Kelurahan',
            'kontak'     => $d->phone ?? '-',
            'status'     => $d->status ?? '-',
            'tanggal'    => $d->created_at,
            'url'        => route('destana.index'),
        ]);

        $kencana = Kencana::with('subdistrict')->latest()->take(5)->get()->map(fn ($d) => (object) [
            'pilar'      => 'Kencana',
            'warna'      => 'orange',
            'nama'       => $d->activity_name ?? '-',
            'keterangan' => $d->description ?? null,
            'lokasi'     => 'Kec. ' . ($d->subdistrict->name ?? '-'),
            'kontak'     => '-',
            'status'     => $d->status ?? '-',
            'tanggal'    => $d->created_at,
            'url'        => route('kencana.index'),
        ]);

        $pestana = Pestana::with('village')->latest()->take(5)->get()->map(fn ($d) => (object) [
            'pilar'      => 'Pestana',
            'warna'      => 'green',
            'nama'       => $d->village->name ?? $d->pesantren_name ?? '-',
            'keterangan' => 'Ketua: ' . ($d->head_name ?? '-'),
            'lokasi'     => 'Pesantren',
            'kontak'     => $d->contact ?? '-',
            'status'     => $d->status ?? '-',
            'tanggal'    => $d->created_at,
            'url'        => route('pestana.index'),
        ]);

        $spab = Spab::with(['subdistrict', 'village'])->latest()->take(5)->get()->map(fn ($d) => (object) [
            'pilar'      => 'SPAB',
            'warna'      => 'purple',
            'nama'       => $d->school_name ?? '-',
            'keterangan' => trim(($d->level ?? '') . ' · ' . ($d->institution ?? ''), ' ·'),
            'lokasi'     => $d->village->name ?? $d->subdistrict->name ?? '-',
            'kontak'     => '-',
            'status'     => $d->status ?? '-',
            'tanggal'    => $d->created_at,
            'url'        => route('spab.index'),
        ]);

        $dataTerbaru = collect()
            ->concat($destana)
            ->concat($kencana)
            ->concat($pestana)
            ->concat($spab)
            ->sortByDesc('tanggal')
            ->take(5)
            ->values();

        return view('prabencana.index', compact(
            'totalDestana', 'totalPestana', 'totalSpab', 'totalKencana', 'dataTerbaru'
        ));
    }
}