@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-screen-2xl p-4 md:p-6 2xl:p-10">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-title-md2 font-bold text-black dark:text-white">Tambah Data Gudang & Rak</h2>
    </div>

    <div class="rounded-sm border border-stroke bg-white shadow-default p-6 max-w-2xl">
        <form action="{{ route('storages.store') }}" method="POST">
            @csrf
            
            <div class="mb-5">
                <label class="mb-2 block text-sm font-medium text-black">Nama Gudang <span class="text-red-500">*</span></label>
                <!-- Ditambahkan maxlength="25" -->
                <input type="text" name="name" value="{{ old('name') }}" maxlength="25" class="w-full rounded border border-stroke bg-transparent py-3 px-4 outline-none transition focus:border-blue-600 active:border-blue-600" placeholder="Contoh: Gudang 1" required>
                <p class="text-gray-500 text-xs mt-1">Hanya huruf dan angka, tanpa simbol (Maksimal 25 Karakter).</p>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="mb-2 block text-sm font-medium text-black">Posisi / Nomor Rak (Opsional)</label>
                <!-- Ditambahkan maxlength="25" -->
                <input type="text" name="position" value="{{ old('position') }}" maxlength="25" class="w-full rounded border border-stroke bg-transparent py-3 px-4 outline-none transition focus:border-blue-600 active:border-blue-600" placeholder="Contoh: Rak 1, Rak A">
                <p class="text-red-500 text-xs mt-1">Posisi maksimal 1 digit angka (contoh: Rak 5) dan maksimal 25 Karakter.</p>
                @error('position')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="mb-2 block text-sm font-medium text-black">Keterangan / Deskripsi (Opsional)</label>
                <!-- Ditambahkan maxlength="100" -->
                <input type="text" name="desc" value="{{ old('desc') }}" maxlength="100" class="w-full rounded border border-stroke bg-transparent py-3 px-4 outline-none transition focus:border-blue-600 active:border-blue-600" placeholder="Contoh: Digunakan khusus untuk logistik makanan">
                @error('desc')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('storages.index') }}" class="rounded-md border border-stroke py-2 px-6 font-medium text-black hover:shadow-1">Batal</a>
                <button type="submit" class="rounded-md bg-blue-600 py-2 px-6 font-medium text-white hover:bg-blue-700">Simpan Data</button>
            </div>
        </form>
    </div>
</div>
@endsection