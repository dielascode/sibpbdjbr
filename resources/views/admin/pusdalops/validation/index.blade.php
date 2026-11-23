@extends('layouts.app')

@section('content')
<div class="rounded-2xl border border-gray-200 bg-white p-6">
    <h1 class="mb-4 text-xl font-semibold text-gray-800">Validasi Laporan Kejadian</h1>

    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    <div class="mb-4 flex flex-wrap gap-2 text-sm">
        @foreach(['pending' => 'Belum Tervalidasi', 'approved' => 'Tervalidasi', 'rejected' => 'Ditolak', 'all' => 'Semua'] as $key => $label)
            <a href="{{ route('validations.index', ['status' => $key]) }}"
               class="rounded-lg px-3 py-1.5 {{ $status === $key ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                {{ $label }}
                @if($key !== 'all') ({{ $counts[$key] ?? 0 }}) @endif
            </a>
        @endforeach
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b text-gray-500">
                <tr>
                    <th class="py-2">Tanggal</th>
                    <th>Jenis Kejadian</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($reports as $r)
                <tr class="border-b">
                    <td class="py-2">{{ \Carbon\Carbon::parse($r->date)->format('d/m/Y') }}</td>
                    <td>{{ $r->event?->name ?? '-' }}</td>
                    <td>{{ $r->village?->name ?? '-' }}</td>
                    <td><x-validation-badge :status="$r->validation_status" /></td>
                    <td>
                        <a href="{{ route('incident_reports.show', $r->id) }}"
                        class="text-blue-600 hover:underline">
                            {{ $r->validation_status === 'pending' ? 'Periksa' : 'Lihat' }}
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="py-6 text-center text-gray-400">Tidak ada laporan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $reports->links() }}</div>
</div>
@endsection