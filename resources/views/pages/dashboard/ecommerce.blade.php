@extends('layouts.app')

@section('content')
<x-common.page-breadcrumb pageTitle="Dashboard" />

<div class="space-y-6">

    {{-- Banner --}}
    <div class="flex flex-col gap-4 rounded-2xl bg-navy-900 p-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <span class="mb-3 inline-block rounded-full border border-brand-600 px-3 py-1 text-xs font-medium text-brand-500">
                Panel Admin BPBD Jember
            </span>
            <h2 class="text-2xl font-semibold leading-tight text-white sm:text-3xl">
                Siaga Bencana,<br>
                <span class="text-brand-500">Kelola Data Lebih Cepat</span>
            </h2>
            <p class="mt-2 max-w-xl text-sm text-slate-300">
                Pantau laporan insiden, dampak, dan stok logistik dalam satu tempat.
            </p>
        </div>
        <a href="{{ url('/superadmin/incident_reports') }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-5 py-3 text-sm font-semibold text-navy-900 hover:bg-brand-400">
            Lihat laporan insiden
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>

    {{-- Kartu statistik --}}
    @php
        $cards = [
            ['label' => 'Laporan Insiden', 'value' => $totalIncidents ?? 0, 'bg' => 'bg-amber-100', 'text' => 'text-amber-800',
             'icon' => 'M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z'],
            ['label' => 'Korban Tercatat', 'value' => $totalVictims ?? 0, 'bg' => 'bg-red-100', 'text' => 'text-red-800',
             'icon' => 'M17 20h5v-2a4 4 0 00-3-3.9M9 20H4v-2a4 4 0 013-3.9m6-6.1a4 4 0 11-8 0 4 4 0 018 0z'],
            ['label' => 'Stok Makanan', 'value' => $totalFood ?? 0, 'bg' => 'bg-green-100', 'text' => 'text-green-800',
             'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10'],
            ['label' => 'Rumah Rusak', 'value' => $totalInfrastructure ?? 0, 'bg' => 'bg-indigo-100', 'text' => 'text-indigo-800',
             'icon' => 'M10.3 4.3a1 1 0 011.4 0l2 2a1 1 0 010 1.4L6 15.4V18h2.6l7.7-7.7a1 1 0 011.4 0l2 2a1 1 0 010 1.4L11.7 21H3v-8.7z'],
        ];
    @endphp

    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ($cards as $c)
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl {{ $c['bg'] }} {{ $c['text'] }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $c['icon'] }}"/></svg>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $c['label'] }}</p>
                <p class="mt-1 text-3xl font-semibold text-gray-800 dark:text-white/90">{{ number_format($c['value'], 0, ',', '.') }}</p>
            </div>
        @endforeach
    </div>

    {{-- Laporan terbaru --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="mb-4 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Laporan Insiden Terbaru</h3>
            <a href="{{ url('/superadmin/incident_reports') }}" class="text-sm font-medium text-brand-700 hover:text-brand-600">Lihat semua</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 text-gray-500 dark:border-gray-800">
                    <tr>
                        <th class="py-3 pr-4 font-medium">#</th>
                        <th class="py-3 pr-4 font-medium">Insiden</th>
                        <th class="py-3 pr-4 font-medium">Tanggal</th>
                        <th class="py-3 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentIncidents ?? [] as $i => $r)
                        <tr class="border-b border-gray-100 last:border-0 dark:border-gray-800">
                            <td class="py-3 pr-4 text-gray-500">{{ $i + 1 }}</td>
                            <td class="py-3 pr-4 font-medium text-gray-800 dark:text-white/90">{{ $r->title ?? ('Laporan #' . $r->id) }}</td>
                            <td class="py-3 pr-4 text-gray-500">{{ optional($r->created_at)->format('d M Y') }}</td>
                            <td class="py-3">
                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-800">
                                    {{ $r->status ?? 'Dilaporkan' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-gray-500">Belum ada laporan insiden.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection