@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-screen-2xl p-4 md:p-6 2xl:p-10">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-title-md2 font-bold text-black dark:text-white">Tambah Sumber Barang</h2>
    </div>

    <div class="rounded-sm border border-stroke bg-white shadow-default p-6 max-w-2xl">
        <form action="{{ route('sources.store') }}" method="POST">
            @csrf
            
            <div class="mb-6">
                <label class="mb-2 block text-sm font-medium text-black">Nama Sumber Barang <span class="text-red-500">*</span></label>
                <!-- Mengubah Dropdown menjadi Input Text -->
                <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded border border-stroke bg-transparent py-3 px-4 outline-none transition focus:border-blue-600 active:border-blue-600" placeholder="Contoh: BPBD PROVINSI, DONATUR, CSR PERUSAHAAN" required>
                <p class="text-gray-500 text-xs mt-1">Hanya huruf dan angka. Sistem akan otomatis menyesuaikan teks menjadi huruf kapital.</p>
                
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('sources.index') }}" class="rounded-md border border-stroke py-2 px-6 font-medium text-black hover:shadow-1">Batal</a>
                <button type="submit" class="rounded-md bg-blue-600 py-2 px-6 font-medium text-white hover:bg-blue-700">Simpan Data</button>
            </div>
        </form>
    </div>
</div>
@endsection