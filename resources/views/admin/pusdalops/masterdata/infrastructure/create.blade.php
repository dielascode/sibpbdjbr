@extends('layouts.app')

@section('content')
    <x-common.component-card title="Tambah Infrastruktur">
        <form action="{{ route('infrastructures.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Nama
                        Infrastruktur</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" maxlength="150" required
                        placeholder="Contoh: Jaringan Listrik"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                    @error('name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="description"
                        class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Keterangan
                        (opsional)</label>
                    <select name="category" id="category" value="{{ old('category') }}" required
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                        <option value="transportasi">Transportasi</option>
                        <option value="pendidikan">Pendidikan</option>
                        <option value="pemerintahan">Pemerintah</option>
                        <option value="kesehatan">Kesehatan </option>
                        <option value="ibadah">Ibadah</option>
                    </select>
                    @error('description')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('infrastructures.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.03]">Batal</a>
                <button type="submit"
                    class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">Simpan</button>
            </div>
        </form>
    </x-common.component-card>
@endsection
