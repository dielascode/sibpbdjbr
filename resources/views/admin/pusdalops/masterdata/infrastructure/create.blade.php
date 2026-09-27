@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Tambah Destana" />

    <x-common.component-card title="Tambah Destana (Desa Tangguh Bencana)">
        <form action="{{ route('incidents.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- Village ID (Desa) --}}
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Jenis Event
                    </label>
                    <select name="event_id" required
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">Pilih Jenis Event</option>
                        {{-- Asumsi data $villages dikirim dari DestanaController --}}
                        @foreach ($kategori as $item)
                            <option value="{{ $item->id }}" {{ old('event_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->name }} </option>
                        @endforeach
                    </select>
                    @error('event_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Leader Name --}}
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Nama Jenis Infrastuktur
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required maxlength="255"
                        placeholder="Contoh: Banjir"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                    @error('name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                {{-- Status --}}
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Status Destana
                    </label>
                    <select name="is_active" required
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">-- Pilih Status --</option>
                        <option value="">Pilih Status</option>
                        <option value="1" {{ old('is_active') === '1' ? 'selected' : '' }}> Aktif </option>
                        <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}> Nonaktif </option>
                    </select>
                    @error('is_active')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Button --}}
            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('incidents.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                    Batal
                </a>

                <button type="submit"
                    class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                    Simpan
                </button>
            </div>
        </form>
    </x-common.component-card>
@endsection


