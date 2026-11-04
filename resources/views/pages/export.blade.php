@extends('layouts.app') <!-- Sesuaikan dengan nama layout TailAdmin milikmu -->

@section('content')
<div class="mx-auto max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <h2 class="mb-6 text-2xl font-bold text-slate-800">Ekspor Laporan Pusdalops</h2>

    <!-- Form akan mengirim data ke method 'process' di Controller -->
    <form action="{{ route('pusdalops.export.process') }}" method="POST" class="space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <!-- Filter Tanggal Mulai -->
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Dari Tanggal</label>
                <input type="date" name="start_date" required class="w-full rounded-lg border border-slate-300 p-2.5">
            </div>

            <!-- Filter Tanggal Selesai -->
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Sampai Tanggal</label>
                <input type="date" name="end_date" required class="w-full rounded-lg border border-slate-300 p-2.5">
            </div>

            <!-- Filter Jenis Bencana -->
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Jenis Bencana</label>
                <select name="jenis_bencana" class="w-full rounded-lg border border-slate-300 p-2.5">
                    <option value="semua">Semua Jenis Bencana</option>
                    <option value="Banjir">Banjir</option>
                    <option value="Tanah Longsor">Tanah Longsor</option>
                    <option value="Gempa Bumi">Gempa Bumi</option>
                </select>
            </div>

            <!-- Filter Kecamatan -->
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Kecamatan</label>
                <select name="kecamatan" class="w-full rounded-lg border border-slate-300 p-2.5">
                    <option value="semua">Semua Kecamatan</option>
                    <option value="Sumbersari">Sumbersari</option>
                    <option value="Patrang">Patrang</option>
                </select>
            </div>
        </div>

        <!-- Tombol Submit -->
        <button type="submit" class="w-full rounded-xl bg-orange-500 py-3 font-semibold text-white transition hover:bg-orange-600">
            Buat & Unduh File PDF
        </button>
    </form>
</div>
@endsection