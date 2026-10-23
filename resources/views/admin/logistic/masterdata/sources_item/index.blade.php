@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-screen-2xl p-4 md:p-6 2xl:p-10">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-title-md2 font-bold text-black dark:text-white">
            Sumber Barang
        </h2>
        <nav>
            <ol class="flex items-center gap-2">
                <li><a class="font-medium hover:text-blue-500" href="{{ url('/') }}">Home</a></li>
                <li class="font-medium text-gray-500">/</li>
                <li class="font-medium text-blue-600">Sumber Barang</li>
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
                <h4 class="text-xl font-bold text-black">Sumber Barang</h4>
                <p class="text-sm text-gray-500">Kelola data sumber barang logistik sistem SIBPBD.</p>
            </div>
            
            <div class="flex items-center gap-3 w-full sm:w-auto">
                @canedit
                <a href="{{ route('sources.create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 py-2 px-4 text-center font-medium text-white hover:bg-blue-700 whitespace-nowrap">
                    + Tambah Sumber
                </a>
                @endcanedit
            </div>
        </div>

        <div class="max-w-full overflow-x-auto">
            <table class="w-full table-auto">
                <thead>
                    <tr class="bg-gray-50 text-left">
                        <th class="py-4 px-4 font-medium text-black w-16">#</th>
                        <th class="py-4 px-4 font-medium text-black">Nama Sumber</th>
                        <th class="py-4 px-4 font-medium text-black text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sources as $index => $source)
                    <tr class="border-b border-stroke hover:bg-gray-50">
                        <td class="py-4 px-4">{{ $index + 1 }}</td>
                        <td class="py-4 px-4 text-black font-medium">{{ $source->name }}</td>
                        <td class="py-4 px-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('sources.edit', $source->id) }}" class="text-yellow-600 hover:text-yellow-800 font-medium text-sm">Edit</a>
                                <form action="{{ route('sources.destroy', $source->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="py-6 text-center text-gray-500">Belum ada data sumber barang.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection