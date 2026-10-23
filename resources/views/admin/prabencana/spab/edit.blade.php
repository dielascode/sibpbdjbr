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
    
    
    <form id="spabForm"
        action="{{ route('spab.store') }}"
        method="POST"
        enctype="multipart/form-data"
        novalidate>
        @csrf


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
                    value="{{ old('peserta_spab', $spab->peserta_spab ?? '') }}"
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

    function cekPesertaSpab() {
        const pesan = validasiPesertaSpab(pesertaSpab.value);

        pesertaSpabError.textContent = pesan;
        pesertaSpabError.classList.toggle('hidden', !pesan);
        pesertaSpab.classList.toggle('border-red-500', !!pesan);

        return !pesan;
    }

    pesertaSpab.addEventListener('input', cekPesertaSpab);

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
        'orang tua/wali murid', 'orang tua', 'wali murid',
        'bpbd', 'relawan', 'masyarakat sekitar',
        'puskesmas', 'pmi'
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