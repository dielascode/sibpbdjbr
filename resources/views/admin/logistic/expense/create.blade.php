@extends('layouts.app')

@section('content')

    <x-common.page-breadcrumb pageTitle="Tambah Pengeluaran Barang" />

    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">

        @if ($errors->any())
            <div
                class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('expenses.store') }}" method="POST" enctype="multipart/form-data">

            @csrf

            <div>
                <label for="date" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Tanggal Pengeluaran
                </label>

                <input type="date" name="date" id="date" value="{{ old('date', now()->format('Y-m-d')) }}"
                    required max="{{ now()->format('Y-m-d') }}"
                    oninvalid="this.setCustomValidity('Tanggal tidak boleh lebih dari hari ini!')"
                    oninput="this.setCustomValidity('')"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                @error('date')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>


            {{-- Laporan Insiden --}}
            <div class="mb-5">
                <label for="incident_select" class="mb-2 block text-sm font-medium text-gray-800 dark:text-white/90">
                    Laporan Insiden
                </label>
                <select name="incident_reports_id" id="incident_select" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 text-sm text-gray-800 focus:border-brand-300 focus:outline-none focus:ring-2 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                    <option value="">-- Pilih Laporan Insiden --</option>
                    @foreach ($incidentReports as $incident)
                        <option value="{{ $incident->id }}"
                                data-address="{{ $incident->full_address }}"
                                data-lat="{{ $incident->latitude }}"
                                data-lng="{{ $incident->longitude }}"
                                @selected(old('incident_reports_id') == $incident->id)>
                            {{ $incident->date }} - {{ $incident->incident?->name }} - {{ $incident->village?->name }}
                        </option>
                    @endforeach
                </select>
                @error('incident_reports_id')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>


            <div>
                <label for="recipient" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Penerima
                </label>

                <input type="text" name="recipient" id="recipient" value="{{ old('recipient') }}" maxlength="150"
                    placeholder="Masukkan nama penerima" required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                @error('recipient')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>


            <div>
                <label for="desc" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Keterangan
                </label>

                <textarea name="desc" id="desc" rows="4" placeholder="Keterangan pengeluaran (opsional)"
                    class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('desc') }}</textarea>

                @error('desc')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Alamat Kejadian (otomatis) --}}
            <div class="mb-5">
                <label for="incident_address" class="mb-2 block text-sm font-medium text-gray-800 dark:text-white/90">
                    Alamat Kejadian
                </label>
                <textarea id="incident_address" rows="2" readonly
                        placeholder="Terisi otomatis setelah memilih laporan insiden"
                        class="w-full cursor-not-allowed rounded-lg border border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-700 placeholder:text-gray-400 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white/80"></textarea>
                <a id="incident_map" href="#" target="_blank" rel="noopener"
                class="mt-1.5 hidden text-sm font-medium text-blue-600 hover:underline">
                    Lihat di Google Maps
                </a>
            </div>

            {{-- Foto Bukti --}}
            <div class="mb-5">
                <label for="photo" class="mb-2 block text-sm font-medium text-gray-800 dark:text-white/90">
                    Foto Bukti <span class="font-normal text-gray-400">(opsional)</span>
                </label>
                <input type="file" name="photo" id="photo" accept="image/png,image/jpeg"
                    class="block w-full cursor-pointer overflow-hidden rounded-lg border border-gray-300 bg-white text-sm text-gray-600 file:mr-4 file:cursor-pointer file:border-0 file:bg-gray-100 file:px-4 file:py-3 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-200 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:file:bg-gray-800 dark:file:text-gray-200">
                <p class="mt-1.5 text-xs text-gray-500">Format JPG/PNG, maksimal 4 MB</p>
                @error('photo')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
                <div id="photo_preview_wrap" class="mt-3 hidden">
                    <img id="photo_preview" alt="Pratinjau foto"
                        class="h-40 rounded-lg border border-gray-200 object-cover">
                </div>
            </div>

            {{-- Dokumen Pendukung --}}
            <div class="mb-6">
                <label for="document" class="mb-2 block text-sm font-medium text-gray-800 dark:text-white/90">
                    Dokumen Pendukung <span class="font-normal text-gray-400">(opsional)</span>
                </label>
                <input type="file" name="document" id="document" accept=".pdf,.doc,.docx"
                    class="block w-full cursor-pointer overflow-hidden rounded-lg border border-gray-300 bg-white text-sm text-gray-600 file:mr-4 file:cursor-pointer file:border-0 file:bg-gray-100 file:px-4 file:py-3 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-200 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:file:bg-gray-800 dark:file:text-gray-200">
                <p class="mt-1.5 text-xs text-gray-500">Format PDF/DOC/DOCX, maksimal 5 MB</p>
                @error('document')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <script>
    const select = document.getElementById('incident_select');
    const addr   = document.getElementById('incident_address');
    const map    = document.getElementById('incident_map');

    function syncAddress() {
        const opt = select.options[select.selectedIndex];
        addr.value = opt.dataset.address || '';

        if (opt.dataset.lat && opt.dataset.lng) {
            map.href = `https://www.google.com/maps?q=${opt.dataset.lat},${opt.dataset.lng}`;
            map.classList.remove('hidden');
        } else {
            map.classList.add('hidden');
        }
    }
    select.addEventListener('change', syncAddress);
    syncAddress();

    function limitSize(input, maxMB) {
        const file = input.files[0];
        if (file && file.size > maxMB * 4024 * 4024) {
            alert(`Ukuran file maksimal ${maxMB} MB.`);
            input.value = '';
            return false;
        }
            return true;
        }

        const photo = document.getElementById('photo');
        const wrap  = document.getElementById('photo_preview_wrap');
        const img   = document.getElementById('photo_preview');

        photo.addEventListener('change', () => {
            if (!limitSize(photo, 2)) { wrap.classList.add('hidden'); return; }
            const file = photo.files[0];
            if (file) {
                img.src = URL.createObjectURL(file);
                wrap.classList.remove('hidden');
            } else {
                wrap.classList.add('hidden');
            }
        });

        document.getElementById('document').addEventListener('change', e => limitSize(e.target, 10));
        </script>

            


            <div class="flex items-center gap-3 pt-2">

                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-blue-600">
                    Simpan
                </button>

                <a href="{{ route('expenses.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-white/[0.03] dark:text-gray-400 dark:hover:bg-white/[0.06]">
                    Batal
                </a>

            </div>

        </form>

    </div>

@endsection
