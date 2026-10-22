@extends('layouts.app')

@section('content')
<x-common.page-breadcrumb pageTitle="Edit SPAB" />

<x-common.component-card title="Edit SPAB (Satuan Pendidikan Aman Bencana)">

    {{-- Error Duplikat --}}
    @if ($errors->has('duplicate'))
        <div class="mb-5 rounded-lg border border-red-500 bg-red-500/10 px-4 py-3">
            <p class="text-sm font-medium text-red-500">
                {{ $errors->first('duplicate') }}
            </p>
        </div>
    @endif

    <form action="{{ route('spab.update', $spab->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            {{-- Nama SPAB --}}
            <div class="md:col-span-2">
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Nama SPAB / Sekolah
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $spab->name) }}"
                    required
                    minlength="3"
                    maxlength="200"
                    pattern="[A-Za-zÀ-ÿ0-9\s.,'()&/-]+"
                    title="Nama minimal 3 karakter dan hanya boleh menggunakan huruf, angka, spasi, serta tanda baca yang diperbolehkan."
                    placeholder="Masukkan nama satuan pendidikan"
                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                >

                @error('name')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>


            {{-- Kecamatan --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Kecamatan
                </label>

                <select
                    name="subdistrict_id"
                    required
                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >
                    <option value="">-- Pilih Kecamatan --</option>

                    @foreach ($subdistricts as $subdistrict)
                        <option
                            value="{{ $subdistrict->id }}"
                            {{ old('subdistrict_id', $spab->subdistrict_id) == $subdistrict->id ? 'selected' : '' }}
                        >
                            {{ $subdistrict->name }}
                        </option>
                    @endforeach
                </select>

                @error('subdistrict_id')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>


            {{-- Desa --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Desa / Kelurahan
                </label>

                <select
                    name="village_id"
                    required
                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >
                    <option value="">-- Pilih Desa --</option>

                    @foreach ($villages as $village)
                        <option
                            value="{{ $village->id }}"
                            {{ old('village_id', $spab->village_id) == $village->id ? 'selected' : '' }}
                        >
                            {{ $village->name }}
                        </option>
                    @endforeach
                </select>

                @error('village_id')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>


            {{-- Instansi --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Instansi
                </label>

                <select
                    name="institution"
                    required
                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >
                    <option value="">-- Pilih Instansi --</option>

                    <option
                        value="dispendikprov"
                        {{ old('institution', $spab->institution) == 'dispendikprov' ? 'selected' : '' }}
                    >
                        Dispendik Provinsi
                    </option>

                    <option
                        value="kemenag"
                        {{ old('institution', $spab->institution) == 'kemenag' ? 'selected' : '' }}
                    >
                        Kemenag
                    </option>

                    <option
                        value="dispendikkab"
                        {{ old('institution', $spab->institution) == 'dispendikkab' ? 'selected' : '' }}
                    >
                        Dispendik Kabupaten
                    </option>
                </select>

                @error('institution')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>


            {{-- Jenjang Pendidikan --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Jenjang Pendidikan
                </label>

                <select
                    name="level_education"
                    required
                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >
                    <option value="">-- Pilih Jenjang --</option>

                    @foreach (['SD', 'SMP', 'SMA', 'SMK', 'MI', 'MTS', 'MA', 'MAK'] as $level)
                        <option
                            value="{{ $level }}"
                            {{ old('level_education', $spab->level_education) == $level ? 'selected' : '' }}
                        >
                            {{ $level }}
                        </option>
                    @endforeach
                </select>

                @error('level_education')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- STATUS --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Status
                </label>

                <select
                    name="status"
                    id="status"
                    required
                    class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >
                    <option value="">-- Pilih Status --</option>

                    <option value="Aktif"
                        {{ old('status', $spab->status) == 'Aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="Pratama"
                        {{ old('status', $spab->status) == 'Pratama' ? 'selected' : '' }}>
                        Pratama
                    </option>
                </select>

                @error('status')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- TANGGAL PELAKSANAAN SPAB --}}
            <div>
                <label for="tanggal_pelaksanaan"
                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Tanggal Pelaksanaan SPAB
                </label>

                <input
                    type="date"
                    name="tanggal_pelaksanaan"
                    id="tanggal_pelaksanaan"
                    value="{{ old('tanggal_pelaksanaan', $spab->tanggal_pelaksanaan ?? '') }}"
                    min="{{ now()->format('Y-m-d') }}"
                    required
                    class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >

                @error('tanggal_pelaksanaan')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>


            {{-- Alamat --}}
            <div class="md:col-span-2">
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Alamat Lengkap
                </label>

                <input
                    type="text"
                    name="address"
                    value="{{ old('address', $spab->address) }}"
                    required
                    minlength="10"
                    maxlength="500"
                    pattern="[A-Za-zÀ-ÿ0-9\s.,'()&/-]+"
                    title="Alamat minimal 10 karakter dan hanya boleh menggunakan karakter yang diperbolehkan."
                    placeholder="Masukkan alamat lengkap sekolah"
                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                >

                @error('address')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>


            {{-- Deskripsi --}}
            <div class="md:col-span-2">
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Deskripsi / Keterangan
                </label>

                <textarea
                    name="desc"
                    rows="4"
                    required
                    minlength="10"
                    placeholder="Masukkan deskripsi mengenai SPAB ini"
                    title="Deskripsi minimal 10 karakter."
                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                >{{ old('desc', $spab->desc) }}</textarea>

                @error('desc')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>
            
            {{-- LINK VIDEO YOUTUBE --}}
            <div class="md:col-span-2">

                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Link Video YouTube (Opsional)
                </label>

                <input
                    type="url"
                    name="youtube_url"
                    id="youtube_url"
                    value="{{ old('youtube_url', $spab->youtube_url) }}"
                    maxlength="2048"
                    placeholder="https://www.youtube.com/watch?v=xxxxxxxxxxx"
                    class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >

                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Masukkan tautan video YouTube yang valid. Kosongkan jika tidak ada video.
                </p>

                <p id="youtubeUrlError" class="mt-1 text-sm text-red-500 hidden"></p>

                @error('youtube_url')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror

            </div>
        </div>


        {{-- Tombol --}}
        <div class="flex justify-end gap-3 mt-6">

            <a
                href="{{ route('spab.index') }}"
                class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.03]"
            >
                Batal
            </a>

            <button
                type="submit"
                class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600"
            >
                Update
            </button>

        </div>

    </form>
</x-common.component-card>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form[action*="/spab/"]');
    const input = document.getElementById('youtube_url');
    const error = document.getElementById('youtubeUrlError');

    if (!form || !input || !error) {
        return;
    }

    function validateYoutubeUrl(value) {
        value = value.trim();

        // Link boleh dikosongkan karena sifatnya opsional.
        if (value === '') {
            return '';
        }

        const pattern =
            /^https?:\/\/(?:www\.)?(?:youtube\.com\/watch\?v=[A-Za-z0-9_-]{11}(?:&[^\s]*)?|youtu\.be\/[A-Za-z0-9_-]{11}(?:\?[^\s]*)?|youtube\.com\/(?:embed|shorts)\/[A-Za-z0-9_-]{11}(?:\?[^\s]*)?)$/i;

        if (!pattern.test(value)) {
            return 'Link tidak valid. Masukkan URL video YouTube yang benar.';
        }

        return '';
    }

    function checkYoutubeUrl() {
        const message = validateYoutubeUrl(input.value);

        error.textContent = message;
        error.classList.toggle('hidden', !message);
        input.classList.toggle('border-red-500', !!message);

        return !message;
    }

    input.addEventListener('input', checkYoutubeUrl);

    form.addEventListener('submit', function (event) {
        if (!checkYoutubeUrl()) {
            event.preventDefault();
            input.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
            input.focus();
        }
    });
});
</script>

@endsection