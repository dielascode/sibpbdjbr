@extends('layouts.app')
@section('content')
    <x-common.page-breadcrumb pageTitle="Edit Jenis Lokasi" />
    <x-common.component-card title="Edit Jenis Lokasi">
        <form action="{{ route('spots.update', $data->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label for="incident_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Jenis Kejadian
                    </label>
                    <select name="incident_id" id="incident_id" required
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">-- Pilih Jenis Kejadian --</option>
                        @foreach ($incidents as $incident)
                            <option value="{{ $incident->id }}"
                                {{ old('incident_id', $data->incident_id) == $incident->id ? 'selected' : '' }}>
                                {{ $incident->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('incident_id')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Nama Jenis Lokasi
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name', $data->name) }}"
                        maxlength="100" required placeholder="Contoh: Permukiman"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                    @error('name')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('spots.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                    Batal
                </a>
                <button type="submit"
                    class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                    Update
                </button>
            </div>
        </form>
    </x-common.component-card>
@endsection
