@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white shadow-md rounded-lg p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Data Kencana</h2>
        
        <form action="{{ route('kencana.update', $kencana->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <!-- Subdistrict Select -->
            <div class="mb-5">
                <label for="subdistrict_id" class="block text-sm font-medium text-gray-700 mb-2">Kecamatan <span class="text-red-500">*</span></label>
                <select name="subdistrict_id" id="subdistrict_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 py-2 px-3 border @error('subdistrict_id') border-red-500 @enderror" required>
                    <option value="">-- Pilih Kecamatan --</option>
                    @foreach($subdistricts as $subdistrict)
                        <option value="{{ $subdistrict->id }}" {{ old('subdistrict_id', $kencana->subdistrict_id) == $subdistrict->id ? 'selected' : '' }}>
                            {{ $subdistrict->name ?? 'Kecamatan ' . $subdistrict->id }}
                        </option>
                    @endforeach
                </select>
                @error('subdistrict_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Activity Name -->
            <div class="mb-5">
                <label for="activity_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Aktivitas <span class="text-red-500">*</span></label>
                <input type="text" name="activity_name" id="activity_name" value="{{ old('activity_name', $kencana->activity_name) }}" maxlength="100" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 py-2 px-3 border @error('activity_name') border-red-500 @enderror" required>
                <p class="text-gray-500 text-xs mt-1">Hanya huruf, angka, spasi, titik, koma, dan strip (Maksimal 100 Karakter).</p>
                @error('activity_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Description -->
            <div class="mb-5">
                <label for="desc" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi (Opsional)</label>
                <textarea name="desc" id="desc" rows="4" maxlength="255" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 py-2 px-3 border @error('desc') border-red-500 @enderror">{{ old('desc', $kencana->desc) }}</textarea>
                <p class="text-gray-500 text-xs mt-1">Hanya huruf, angka, spasi, titik, koma, dan strip (Maksimal 255 Karakter).</p>
                @error('desc') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Status Select -->
            <div class="mb-6">
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status <span class="text-red-500">*</span></label>
                <select name="status" id="status" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 py-2 px-3 border @error('status') border-red-500 @enderror" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="Perencanaan" {{ old('status', $kencana->status) == 'Perencanaan' ? 'selected' : '' }}>Perencanaan</option>
                    <option value="Sedang Berjalan" {{ old('status', $kencana->status) == 'Sedang Berjalan' ? 'selected' : '' }}>Sedang Berjalan</option>
                    <option value="Selesai" {{ old('status', $kencana->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
                @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Buttons -->
            <div class="flex items-center gap-4">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-6 rounded shadow">
                    Update Data
                </button>
                <a href="{{ route('kencana.index') }}" class="text-gray-600 hover:text-gray-900 font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection