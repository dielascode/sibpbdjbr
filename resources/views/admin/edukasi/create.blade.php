@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Tambah Data Edukasi</h1>
        <p class="text-sm text-gray-500">Masukkan informasi konten edukasi baru.</p>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6 border border-gray-200">
        <form action="{{ route('edukasi.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul Edukasi</label>
                <!-- Tambahan pattern regex untuk validasi frontend dari browser -->
                <input type="text" name="title" id="title" value="{{ old('title') }}" required 
                    pattern="[a-zA-Z0-9\s]+" 
                    title="Hanya huruf dan angka yang diperbolehkan (tanpa simbol)"
                    placeholder="Contoh: Mitigasi Gempa Bumi"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2 border">
                <p class="text-xs text-gray-500 mt-1">Hanya gunakan huruf dan angka. Simbol tidak diizinkan.</p>
                @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                <select name="category_id" id="category_id" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2 border">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <!-- Jika ID dari DB bukan 1 atau 2, Controller akan otomatis menolak -->
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="link_youtube" class="block text-sm font-medium text-gray-700 mb-1">Link YouTube (Opsional)</label>
                <input type="url" name="link_youtube" id="link_youtube" value="{{ old('link_youtube') }}" placeholder="https://youtube.com/..." class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2 border">
                @error('link_youtube') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label for="desc" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Lengkap</label>
                <!-- Textarea tidak support atribut pattern, jadi kita berikan petunjuk teks dan biarkan Controller yang memblokir -->
                <textarea name="desc" id="desc" rows="5" required 
                        placeholder="Masukkan penjelasan detail di sini..."
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2 border">{{ old('desc') }}</textarea>
                <p class="text-xs text-gray-500 mt-1">Hanya gunakan huruf, angka, dan tanda baca dasar (titik, koma, tanda tanya, strip).</p>
                @error('desc') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('edukasi.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-2 px-4 rounded-lg">Batal</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg">Simpan Data</button>
            </div>
        </form>
    </div>
</div>
@endsection