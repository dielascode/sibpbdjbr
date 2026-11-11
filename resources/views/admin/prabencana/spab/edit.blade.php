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

   <form id="spabForm"
    action="{{ route('spab.update', $spab->id) }}"
    method="POST"
    enctype="multipart/form-data"
    novalidate>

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

                    <option value="Tangguh"
                        {{ old('status', $spab->status) == 'Tangguh' ? 'selected' : '' }}>
                        Tangguh
                    </option>

                    <option value="Tanggap"
                        {{ old('status', $spab->status) == 'Tanggap' ? 'selected' : '' }}>
                        Tanggap
                    </option>

                    <option value="Tangkas"
                        {{ old('status', $spab->status) == 'Tangkas' ? 'selected' : '' }}>
                        Tangkas
                    </option>
                </select>

                @error('status')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

                {{-- TANGGAL PELAKSANAAN SPAB --}}
                <div class="mb-4">
                    <label for="tanggal_pelaksanaan"
                        class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Tanggal Pelaksanaan SPAB <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">
                        {{-- Kita ubah menjadi type="text" karena Flatpickr yang akan meng-handle kalendernya --}}
                        <input type="text" name="tanggal_pelaksanaan" id="tanggal_pelaksanaan"
                            value="{{ old('tanggal_pelaksanaan') }}" required placeholder="Pilih Tanggal Pelaksanaan"
                            class="datepicker-spab dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 pr-10 text-sm text-gray-800 focus:border-brand-300 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                        {{-- Ikon Kalender SVG (Gaya Google Forms) --}}
                        <div
                            class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-500 dark:text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                    </div>

                    @error('tanggal_pelaksanaan')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            
            {{-- JUMLAH PESERTA SPAB --}}
            <div class="md:col-span-2">

                <label class="mb-3 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Jumlah Peserta SPAB
                </label>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

                    {{-- SISWA --}}
                    <div>
                        <label for="jumlah_siswa"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Siswa
                        </label>

                        <input
                            type="number"
                            name="jumlah_siswa"
                            id="jumlah_siswa"
                            value="{{ old('jumlah_siswa', $spab->jumlah_siswa ?? 0) }}"
                            min="0"
                            max="10000"
                            step="1"
                            inputmode="numeric"
                            required
                            placeholder="Jumlah siswa"
                            class="jumlah-peserta dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >

                        <p class="jumlah-peserta-error mt-1 text-xs text-red-500 hidden"></p>

                        @error('jumlah_siswa')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- GURU --}}
                    <div>
                        <label for="jumlah_guru"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Guru
                        </label>

                        <input
                            type="number"
                            name="jumlah_guru"
                            id="jumlah_guru"
                            value="{{ old('jumlah_guru', $spab->jumlah_guru ?? 0) }}"
                            min="0"
                            max="1000"
                            step="1"
                            inputmode="numeric"
                            required
                            placeholder="Jumlah guru"
                            class="jumlah-peserta dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >

                        <p class="jumlah-peserta-error mt-1 text-xs text-red-500 hidden"></p>

                        @error('jumlah_guru')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- TENAGA KEPENDIDIKAN --}}
                    <div>
                        <label for="jumlah_tenaga_kependidikan"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Tenaga Kependidikan
                        </label>

                        <input
                            type="number"
                            name="jumlah_tenaga_kependidikan"
                            id="jumlah_tenaga_kependidikan"
                            value="{{ old('jumlah_tenaga_kependidikan', $spab->jumlah_tenaga_kependidikan ?? 0) }}"
                            min="0"
                            max="1000"
                            step="1"
                            inputmode="numeric"
                            required
                            placeholder="Jumlah tenaga kependidikan"
                            class="jumlah-peserta dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >

                        <p class="jumlah-peserta-error mt-1 text-xs text-red-500 hidden"></p>

                        @error('jumlah_tenaga_kependidikan')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                    Isi jumlah peserta sesuai kategori. Gunakan 0 jika tidak ada peserta.
                    Jumlah harus berupa bilangan bulat dari 0 sampai 10000 orang untuk siswa, dan dari 0 sampai 1000 orang untuk guru dan tenaga kependidikan.
                </p>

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
            
            {{-- DOKUMEN SPAB --}}
            <div class="col-span-2 w-full min-w-0">
                <label for="dokumen_spab"
                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Upload Dokumen SPAB (PDF)
                    <span class="text-gray-400 font-normal">- Opsional</span>
                </label>

                @if ($spab->dokumen_spab)
                    <p class="mb-2 text-sm text-gray-600 dark:text-gray-400">
                        Dokumen saat ini:
                        <a href="{{ asset('storage/' . $spab->dokumen_spab) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="text-blue-600 hover:underline dark:text-blue-400">
                            Lihat Dokumen PDF
                        </a>
                    </p>
                @endif
                
                <input
                    type="file"
                    name="dokumen_spab"
                    id="dokumen_spab"
                    accept=".pdf,application/pdf"
                    class="block h-11 w-full min-w-0 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >

                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Pilih PDF baru jika ingin mengganti dokumen. Kosongkan jika ingin mempertahankan dokumen lama. Maksimal 10 MB.
                </p>

                <p id="dokumenSpabError"
                    class="mt-1 text-sm text-red-500 hidden"></p>

                @error('dokumen_spab')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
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

<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputs = document.querySelectorAll('.jumlah-peserta');
    const form = document.getElementById('spabForm');

    if (!form || inputs.length === 0) {
        return;
    }

    function validasiJumlah(input) {

        const error = input.parentElement.querySelector(
            '.jumlah-peserta-error'
        );

        const nilai = input.value.trim();
        let pesan = '';

        if (nilai === '') {
            pesan = 'Jumlah peserta wajib diisi.';
        } else if (!/^\d+$/.test(nilai)) {
            pesan = 'Masukkan bilangan bulat tanpa huruf atau desimal.';
        } else {
            const jumlah = Number(nilai);

            if (!Number.isSafeInteger(jumlah)) {
                pesan = 'Jumlah peserta tidak valid.';
            } else if (jumlah < 0) {
                pesan = 'Jumlah peserta tidak boleh negatif.';
            } else if (jumlah > 100000) {
                pesan = 'Jumlah peserta maksimal 100.000 orang.';
            }
        }

        error.textContent = pesan;
        error.classList.toggle('hidden', !pesan);

        input.classList.toggle('border-red-500', !!pesan);

        return pesan === '';
    }

    inputs.forEach(function (input) {

        input.addEventListener('input', function () {
            validasiJumlah(input);
        });

        input.addEventListener('blur', function () {
            validasiJumlah(input);
        });

    });

    form.addEventListener('submit', function (event) {

        let semuaValid = true;
        let inputPertamaError = null;

        inputs.forEach(function (input) {

            if (!validasiJumlah(input)) {
                semuaValid = false;

                if (!inputPertamaError) {
                    inputPertamaError = input;
                }
            }

        });

        if (!semuaValid) {
            event.preventDefault();

            inputPertamaError.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            inputPertamaError.focus();
        }

    });

});
</script>

    {{-- JS Input Tanggal SPAB --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            flatpickr(".datepicker-spab", {
                locale: "id",
                dateFormat: "Y-m-d",
                altInput: true,
                altFormat: "d F Y",
                disableMobile: "true",
                onChange: function(selectedDates, dateStr, instance) {
                    // (Opsional)
                }
            });
        });
    </script>
@endsection