@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Edit Call Center" />

    {{-- Alert Notifikasi Gagal dari Controller / Exception --}}
    @if (session('error'))
        <div class="mb-4 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800 dark:border-red-800/40 dark:bg-red-500/10 dark:text-red-400">
            <svg class="h-5 w-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <span class="text-sm font-medium">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Alert Ringkasan Jika Ada Input Tidak Valid --}}
    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 dark:border-red-800/40 dark:bg-red-500/10">
            <div class="flex items-center gap-2 text-sm font-semibold text-red-800 dark:text-red-400">
                <svg class="h-5 w-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <span>Data gagal diperbarui. Silakan periksa kembali input berikut:</span>
            </div>
            <ul class="mt-2 list-inside list-disc text-xs text-red-700 dark:text-red-300">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <x-common.component-card title="Edit Call Center">

        <form action="{{ route('call_centers.update', $callCenter->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- Nama Instansi --}}
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Nama Instansi / Unit <span class="text-red-500">*</span>
                    </label>

                    <input type="text" name="name" value="{{ old('name', $callCenter->name) }}" required minlength="3" maxlength="50"
                        placeholder="Masukkan nama instansi (contoh: Posko BPBD, Damkar, PMI)"
                        oninput="this.value = this.value.replace(/[^a-zA-Z\s.,-]/g, '')"
                        class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 {{ $errors->has('name') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/10' : 'border-gray-300 focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:focus:border-brand-800' }}">

                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Masukkan nama instansi atau posko layanan darurat yang bersangkutan.
                    </p>

                    @error('name')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Nomor Telepon --}}
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Nomor Telepon <span class="text-red-500">*</span>
                    </label>

                    <input type="tel" name="phone_number" value="{{ old('phone_number', $callCenter->phone_number) }}" required minlength="8" maxlength="15"
                        placeholder="Contoh: 081234567890"
                        oninput="this.value = this.value.replace(/[^0-9+]/g, '')"
                        class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 {{ $errors->has('phone_number') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/10' : 'border-gray-300 focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:focus:border-brand-800' }}">

                    @error('phone_number')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Alamat --}}
                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Alamat <span class="text-red-500">*</span>
                    </label>

                    <textarea name="address" rows="4" required minlength="10" maxlength="255" placeholder="Masukkan alamat lengkap instansi (min. 10 karakter)"
                        oninput="this.value = this.value.replace(/[^a-zA-Z0-9\s.,\/\-#]/g, '').replace(/([.,\/\-#])\1+/g, '$1')"
                        class="dark:bg-dark-900 shadow-theme-xs w-full rounded-lg border bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 {{ $errors->has('address') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/10' : 'border-gray-300 focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:focus:border-brand-800' }}">{{ old('address', $callCenter->address) }}</textarea>

                    @error('address')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>

            {{-- Button --}}
            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('call_centers.index') }}"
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