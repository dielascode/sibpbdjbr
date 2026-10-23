@extends('layouts.app')

@section('content')

<x-common.page-breadcrumb pageTitle="Tambah SPAB" />

<x-common.component-card title="Tambah SPAB (Satuan Pendidikan Aman Bencana)">

    {{-- ERROR UMUM --}}
    @if ($errors->any())
        <div class="mb-6 rounded-lg border border-red-500 bg-red-500/10 p-4">
            <div class="font-semibold text-red-500">
                Data belum dapat disimpan.
            </div>

            <ul class="mt-2 list-disc pl-5 text-sm text-red-500">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form id="spabForm"
        action="{{ route('spab.store') }}"
        method="POST"
        enctype="multipart/form-data"
        novalidate
        >
        @csrf



        @csrf

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            {{-- NAMA SPAB --}}
            <div class="md:col-span-2">

                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Nama SPAB / Sekolah
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name') }}"
                    minlength="3"
                    maxlength="200"
                    required
                    placeholder="Masukkan nama satuan pendidikan"
                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                >

                <p id="nameError" class="mt-1 text-sm text-red-500 hidden"></p>

                @error('name')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            {{-- KECAMATAN --}}
            <div>

                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Kecamatan
                </label>

                <select
                    name="subdistrict_id"
                    required
                    class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >

                    <option value="">-- Pilih Kecamatan --</option>

                    @foreach ($subdistricts as $subdistrict)

                        <option
                            value="{{ $subdistrict->id }}"
                            {{ old('subdistrict_id') == $subdistrict->id ? 'selected' : '' }}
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


            {{-- DESA --}}
            <div>

                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Desa / Kelurahan
                </label>

                <select
                    name="village_id"
                    required
                    class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >

                    <option value="">-- Pilih Desa --</option>

                    @foreach ($villages as $village)

                        <option
                            value="{{ $village->id }}"
                            {{ old('village_id') == $village->id ? 'selected' : '' }}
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


            {{-- INSTANSI --}}
            <div>

                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Instansi
                </label>

                <select
                    name="institution"
                    required
                    class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >

                    <option value="">-- Pilih Instansi --</option>

                    <option
                        value="dispendikprov"
                        {{ old('institution') == 'dispendikprov' ? 'selected' : '' }}
                    >
                        Dispendik Provinsi
                    </option>

                    <option
                        value="kemenag"
                        {{ old('institution') == 'kemenag' ? 'selected' : '' }}
                    >
                        Kemenag
                    </option>

                    <option
                        value="dispendikkab"
                        {{ old('institution') == 'dispendikkab' ? 'selected' : '' }}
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


            {{-- JENJANG --}}
            <div>

                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Jenjang Pendidikan
                </label>

                <select
                    name="level_education"
                    required
                    class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >

                    <option value="">-- Pilih Jenjang --</option>

                    @foreach (['SD','SMP','SMA','SMK','MI','MTS','MA','MAK'] as $level)

                        <option
                            value="{{ $level }}"
                            {{ old('level_education') == $level ? 'selected' : '' }}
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
                    required
                    class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >
                    <option value="">-- Pilih Status --</option>

                    <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="Pratama" {{ old('status') == 'Pratama' ? 'selected' : '' }}>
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
                    value="{{ old('tanggal_pelaksanaan') }}"
                    min="{{ now()->format('Y-m-d') }}"
                    required
                    class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >

                @error('tanggal_pelaksanaan')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
 
            {{-- PESERTA SPAB --}}
            <div>
                <label for="peserta_spab"
                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Peserta SPAB
                </label>

                <input
                    type="text"
                    name="peserta_spab"
                    id="peserta_spab"
                    value="{{ old('peserta_spab') }}"
                    minlength="3"
                    maxlength="500"
                    required
                    placeholder="Contoh: Siswa, Guru, Kepala Sekolah"
                    autocomplete="off"
                    class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >

                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Masukkan kelompok peserta SPAB yang sesuai. Pisahkan dengan koma jika lebih dari satu.
                </p>

                <p id="pesertaSpabError" class="mt-1 text-sm text-red-500 hidden"></p>

                @error('peserta_spab')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>



            {{-- ALAMAT --}}
            <div class="md:col-span-2">

                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Alamat Lengkap
                </label>

                <input
                    type="text"
                    name="address"
                    id="address"
                    value="{{ old('address') }}"
                    minlength="10"
                    maxlength="500"
                    required
                    placeholder="Masukkan alamat lengkap sekolah"
                    class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >

                <p id="addressError" class="mt-1 text-sm text-red-500 hidden"></p>

                @error('address')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            {{-- DESKRIPSI --}}
            <div class="md:col-span-2">

                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Deskripsi / Keterangan
                </label>

                <textarea
                    name="desc"
                    id="desc"
                    rows="4"
                    minlength="10"
                    maxlength="1000"
                    required
                    placeholder="Masukkan deskripsi mengenai SPAB ini"
                    class="dark:bg-dark-900 shadow-theme-xs w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >{{ old('desc') }}</textarea>

                <p id="descError" class="mt-1 text-sm text-red-500 hidden"></p>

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

                <input
                    type="file"
                    name="dokumen_spab"
                    id="dokumen_spab"
                    accept=".pdf,application/pdf"
                    class="block h-11 w-full min-w-0 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >

                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Format yang diizinkan hanya PDF. Ukuran maksimal 20 MB.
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
                        value="{{ old('youtube_url', $spab->youtube_url ?? '') }}"
                        maxlength="2048"
                        placeholder="https://www.youtube.com/watch?v=xxxxxxxxxxx"
                        class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                    >

                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Masukkan tautan video YouTube. Kolom ini boleh dikosongkan.
                    </p>

                    <p id="youtubeUrlError" class="mt-1 text-sm text-red-500 hidden"></p>

                    @error('youtube_url')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                   
                </div>

        </div>


        {{-- BUTTON --}}
        <div class="flex justify-end gap-3 mt-6">

            <a
                href="{{ route('spab.index') }}"
                class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300"
            >
                Batal
            </a>

            <button
                type="submit"
                id="submitButton"
                class="rounded-lg bg-blue-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-600"
            >
                Simpan
            </button>

        </div>

    </form>

</x-common.component-card>


{{-- ========================================================= --}}
{{-- JAVASCRIPT VALIDASI LANGSUNG --}}
{{-- ========================================================= --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    youtubeUrl.addEventListener('input', function () {
    const error = validateYoutubeUrl(youtubeUrl.value);

    showError(
        youtubeUrl,
        youtubeUrlError,
        error
    );
});

    const pesertaSpab = document.getElementById('peserta_spab');
    const pesertaSpabError = document.getElementById('pesertaSpabError');

    const daftarPesertaSpab = [
        'siswa',
        'peserta didik',
        'guru',
        'kepala sekolah',
        'tenaga kependidikan',
        'komite sekolah',
        'orang tua',
        'wali murid'
    ];

    const dokumenSpab = document.getElementById('dokumen_spab');
    const dokumenSpabError = document.getElementById('dokumenSpabError');

    const form = document.getElementById('spabForm');

    const name = document.getElementById('name');
    const address = document.getElementById('address');
    const desc = document.getElementById('desc');
    const youtubeUrl = document.getElementById('youtube_url');

    const youtubeUrlError = document.getElementById('youtubeUrlError');
    const nameError = document.getElementById('nameError');
    const addressError = document.getElementById('addressError');
    const descError = document.getElementById('descError');

    /*
    |--------------------------------------------------------------------------
    | Fungsi validasi
    |--------------------------------------------------------------------------
    */

    function validateText(value, fieldName, minLength) {

        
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

        function validasiPesertaSpab(value) {
        if (!value.trim()) {
            return 'Peserta SPAB wajib diisi.';
        }

        const peserta = value.split(',').map(item =>
            item.trim().toLocaleLowerCase('id-ID')
        );

        if (peserta.some(item => item === '')) {
            return 'Jangan biarkan kelompok peserta kosong di antara tanda koma.';
        }

        if (/(.)\1{2,}/u.test(value)) {
            return 'Input tidak boleh berisi karakter yang sama berulang kali.';
        }

        const pesertaTidakValid = peserta.filter(
            item => !daftarPesertaSpab.includes(item)
        );

        if (pesertaTidakValid.length > 0) {
            return 'Peserta tidak dikenali. Gunakan kelompok peserta SPAB yang tersedia, seperti Siswa, Guru, atau Kepala Sekolah.';
        }

        return '';
    }

        function validasiDokumenSpab() {
        const file = dokumenSpab.files[0];
        let pesan = '';

        // Dokumen bersifat opsional.
        if (file) {
            const namaValid = /\.pdf$/i.test(file.name);
            const tipeValid = file.type === 'application/pdf';
            const ukuranValid = file.size <= 10 * 1024 * 1024;

            if (!namaValid || !tipeValid) {
                pesan = 'Dokumen harus berupa file PDF.';
            } else if (!ukuranValid) {
                pesan = 'Ukuran dokumen maksimal 20 MB.';
            }
        }
            dokumenSpabError.textContent = pesan;
            dokumenSpabError.classList.toggle('hidden', !pesan);
            dokumenSpab.classList.toggle('border-red-500', !!pesan);

            return pesan === '';
        }

        dokumenSpab.addEventListener('change', validasiDokumenSpab);
            if (!validasiDokumenSpab()) {
            event.preventDefault();
            dokumenSpab.focus();
            return;
        }

        value = value.trim();

        if (value.length === 0) {
            return fieldName + ' wajib diisi.';
        }

        if (value.length < minLength) {
            return fieldName + ' minimal ' + minLength + ' karakter.';
        }

        // Harus memiliki huruf
        if (!/[a-zA-ZÀ-ÿ]/.test(value)) {
            return fieldName + ' harus mengandung huruf.';
        }

        // Menolak karakter yang sama 3 kali atau lebih.
        // Contoh:
        // 000
        // aaa
        // ...
        // (((
        // )))

        if (/(.)\1{2,}/u.test(value)) {
            return fieldName + ' tidak boleh memiliki karakter yang sama secara berulang 3 kali atau lebih.';
        }

        // Menolak hanya simbol
        if (/^[^a-zA-ZÀ-ÿ0-9]+$/u.test(value)) {
            return fieldName + ' tidak boleh hanya berisi simbol.';
        }

        return '';
    }


    /*
    |--------------------------------------------------------------------------
    | Tampilkan error
    |--------------------------------------------------------------------------
    */

    function showError(element, errorElement, message) {

        if (message) {

            errorElement.textContent = message;
            errorElement.classList.remove('hidden');

            element.classList.add('border-red-500');
            element.classList.remove('border-gray-300');

            return false;

        } else {

            errorElement.textContent = '';
            errorElement.classList.add('hidden');

            element.classList.remove('border-red-500');
            element.classList.add('border-gray-300');

            return true;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Validasi Nama
    |--------------------------------------------------------------------------
    */

    name.addEventListener('input', function () {

        const error = validateText(
            name.value,
            'Nama SPAB',
            3
        );

        showError(
            name,
            nameError,
            error
        );

    });


    /*
    |--------------------------------------------------------------------------
    | Validasi Alamat
    |--------------------------------------------------------------------------
    */

    address.addEventListener('input', function () {

        const error = validateText(
            address.value,
            'Alamat',
            10
        );

        showError(
            address,
            addressError,
            error
        );

    });


    /*
    |--------------------------------------------------------------------------
    | Validasi Deskripsi
    |--------------------------------------------------------------------------
    */

    desc.addEventListener('input', function () {

        const error = validateText(
            desc.value,
            'Deskripsi',
            10
        );

        showError(
            desc,
            descError,
            error
        );

    });


    /*
    |--------------------------------------------------------------------------
    | VALIDASI SAAT SUBMIT
    |--------------------------------------------------------------------------
    */

    form.addEventListener('submit', function (event) {

        const nameValid = showError(
            name,
            nameError,
            validateText(name.value, 'Nama SPAB', 3)
        );

        const addressValid = showError(
            address,
            addressError,
            validateText(address.value, 'Alamat', 10)
        );

        const descValid = showError(
            desc,
            descError,
            validateText(desc.value, 'Deskripsi', 10)
        );
        const youtubeUrlValid = showError(
            youtubeUrl,
            youtubeUrlError,
            validateYoutubeUrl(youtubeUrl.value)
        );
        function cekPesertaSpab() {
            const pesan = validasiPesertaSpab(pesertaSpab.value);

            pesertaSpabError.textContent = pesan;
            pesertaSpabError.classList.toggle('hidden', !pesan);
            pesertaSpab.classList.toggle('border-red-500', !!pesan);

            return !pesan;
        }

        pesertaSpab.addEventListener('input', cekPesertaSpab);
        

        if (!nameValid || !addressValid || !descValid) {

            event.preventDefault();

            // Scroll ke bagian error pertama
            const firstError =
                document.querySelector('.border-red-500');

            if (firstError) {
                firstError.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }

        }

    });

});

</script>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('peserta_spab');
    const error = document.getElementById('pesertaSpabError');
    const form = document.getElementById('spabForm');

    if (!input || !error || !form) return;

    const daftar = [
        'siswa', 'peserta didik', 'guru', 'kepala sekolah',
        'tenaga kependidikan', 'komite sekolah',
        'orang tua/wali murid', 'orang tua', 'wali murid'
    ];

    function periksa() {
        const nilai = input.value.trim();
        let pesan = '';

        if (!nilai) {
            pesan = 'Peserta SPAB wajib diisi.';
        } else {
            const daftarIsi = nilai.split(',').map(x =>
                x.trim().toLocaleLowerCase('id-ID')
            );

            if (daftarIsi.some(x => x === '')) {
                pesan = 'Periksa kembali pemisah koma pada daftar peserta.';
            } else if (/(.)\1{2,}/u.test(nilai)) {
                pesan = 'Input tidak boleh berisi karakter berulang seperti aaa atau !!!.';
            } else if (daftarIsi.some(x => !daftar.includes(x))) {
                pesan = 'Kelompok peserta tidak dikenali. Contoh: Siswa, Guru, Kepala Sekolah.';
            }
        }

        error.textContent = pesan;
        error.classList.toggle('hidden', !pesan);
        input.classList.toggle('border-red-500', !!pesan);

        return pesan === '';
    }

    input.addEventListener('input', periksa);

    form.addEventListener('submit', function (event) {
        if (!periksa()) {
            event.preventDefault();
            input.focus();
            input.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
});
</script>

@endsection