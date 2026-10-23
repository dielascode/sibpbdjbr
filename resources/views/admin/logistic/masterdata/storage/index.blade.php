@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-screen-2xl p-4 md:p-6 2xl:p-10">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-title-md2 font-bold text-black dark:text-white">Master Data Gudang</h2>
        <nav>
            <ol class="flex items-center gap-2">
                <li><a class="font-medium hover:text-blue-500" href="{{ url('/') }}">Home</a></li>
                <li class="font-medium text-gray-500">/</li>
                <li class="font-medium text-blue-600">Gudang</li>
            </ol>
        </nav>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-green-700 border border-green-200">
            {{ session('success') }}
        </div>
    @endif

    <div class="rounded-sm border border-stroke bg-white px-5 pt-6 pb-2.5 shadow-default sm:px-7.5 xl:pb-1">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
            <div>
                <h4 class="text-xl font-bold text-black">Data Gudang</h4>
                <p class="text-sm text-gray-500">Kelola lokasi penyimpanan logistik.</p>
            </div>
            
            <div class="flex items-center gap-3 w-full sm:w-auto">
                @canedit
                <a href="{{ route('storages.create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 py-2 px-4 text-center font-medium text-white hover:bg-blue-700 whitespace-nowrap">
                    + Tambah Gudang
                </a>
                @endcanedit
            </div>
        </div>

        <div class="max-w-full overflow-x-auto">
            <table class="w-full table-auto">
                <thead>
                    <tr class="bg-gray-50 text-left">
                        <th class="py-4 px-4 font-medium text-black">#</th>
                        <th class="py-4 px-4 font-medium text-black">Nama Gudang</th>
                        <th class="py-4 px-4 font-medium text-black">Posisi</th>
                        <th class="py-4 px-4 font-medium text-black">Keterangan</th>
                        <!-- Kolom baru untuk membedakan data yang namanya sama -->
                        <th class="py-4 px-4 font-medium text-black">Tanggal Input</th>
                        <th class="py-4 px-4 font-medium text-black text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($storages as $index => $storage)
                    <tr class="border-b border-stroke hover:bg-gray-50">
                        <td class="py-4 px-4">{{ $index + 1 }}</td>
                        <td class="py-4 px-4 text-black font-medium">{{ $storage->name }}</td>
                        <td class="py-4 px-4 text-gray-500">{{ $storage->position ?? '-' }}</td>
                        <td class="py-4 px-4 text-gray-500">{{ $storage->desc ?? '-' }}</td>
                        <!-- Menampilkan data tanggal (created_at) dengan format Hari-Bulan-Tahun Jam:Menit -->
                        <td class="py-4 px-4 text-gray-500">{{ $storage->created_at->format('d-m-Y H:i') }}</td>
                        <td class="py-4 px-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('storages.edit', $storage->id) }}" class="text-yellow-600 hover:text-yellow-800 font-medium text-sm">Edit</a>
                                <form action="{{ route('storages.destroy', $storage->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-6 text-center text-gray-500">Belum ada data gudang.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection