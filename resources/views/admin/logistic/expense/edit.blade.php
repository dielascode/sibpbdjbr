
@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Ubah Pengeluaran Barang" />

    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('expenses.update', $expense->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Nomor Pengeluaran --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Nomor Pengeluaran
                </label>

                <p class="rounded-lg border border-gray-300 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    {{ $expense->expen_number }}
                </p>

                <p class="mt-1 text-xs text-gray-500">
                    Nomor pengeluaran dibuat otomatis dan tidak dapat diubah.
                </p>
            </div>

            {{-- Tanggal Pengeluaran --}}
            <div>
                <label for="date" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Tanggal Pengeluaran
                </label>

                <input type="date" name="date" id="date"
                    value="{{ old('date', $expense->date?->format('Y-m-d')) }}"
                    required max="{{ now()->format('Y-m-d') }}"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                @error('date')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Laporan Insiden --}}
            <div>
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
                            @selected(old('incident_reports_id', $expense->incident_reports_id) == $incident->id)>
                            {{ $incident->date }} - {{ $incident->incident?->name }} - {{ $incident->village?->name }}
                        </option>
                    @endforeach
                </select>

                @error('incident_reports_id')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Penerima --}}
            <div>
                <label for="recipient" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Penerima
                </label>

                <input type="text" name="recipient" id="recipient"
                    value="{{ old('recipient', $expense->recipient) }}"
                    maxlength="150" placeholder="Masukkan nama penerima" required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                @error('recipient')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Keterangan --}}
            <div>
                <label for="desc" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Keterangan
                </label>

                <textarea name="desc" id="desc" rows="4"
                    placeholder="Keterangan pengeluaran (opsional)"
                    class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('desc', $expense->desc) }}</textarea>

                @error('desc')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Alamat Kejadian --}}
            <div>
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
            <div>
                <label for="photo" class="mb-2 block text-sm font-medium text-gray-800 dark:text-white/90">
                    Foto Bukti <span class="font-normal text-gray-400">(opsional)</span>
                </label>

                @if ($expense->photo)
                    <div class="mb-3 flex items-start gap-4">
                        <a href="{{ route('expenses.attachment', [$expense->id, 'photo']) }}" target="_blank" rel="noopener">
                            <img src="{{ route('expenses.attachment', [$expense->id, 'photo']) }}"
                                alt="Foto saat ini"
                                class="h-28 rounded-lg border border-gray-200 object-cover">
                        </a>

                        <label class="mt-1 flex cursor-pointer items-center gap-2 text-sm text-red-600">
                            <input type="checkbox" name="remove_photo" value="1"
                                class="h-4 w-4 rounded border-gray-300">
                            Hapus foto ini
                        </label>
                    </div>

                    <p class="mb-2 text-xs text-gray-500">
                        Pilih file baru di bawah untuk mengganti foto.
                    </p>
                @endif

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
            <div>
                <label for="document" class="mb-2 block text-sm font-medium text-gray-800 dark:text-white/90">
                    Dokumen Pendukung <span class="font-normal text-gray-400">(opsional)</span>
                </label>

                @if ($expense->document)
                    <div class="mb-3 flex flex-wrap items-center gap-4">
                        <a href="{{ route('expenses.attachment', [$expense->id, 'document']) }}" target="_blank" rel="noopener"
                            class="text-sm font-medium text-blue-600 hover:underline">
                            {{ basename($expense->document) }}
                        </a>

                        <label class="flex cursor-pointer items-center gap-2 text-sm text-red-600">
                            <input type="checkbox" name="remove_document" value="1"
                                class="h-4 w-4 rounded border-gray-300">
                            Hapus dokumen ini
                        </label>
                    </div>

                    <p class="mb-2 text-xs text-gray-500">
                        Pilih file baru di bawah untuk mengganti dokumen.
                    </p>
                @endif

                <input type="file" name="document" id="document" accept=".pdf,.doc,.docx"
                    class="block w-full cursor-pointer overflow-hidden rounded-lg border border-gray-300 bg-white text-sm text-gray-600 file:mr-4 file:cursor-pointer file:border-0 file:bg-gray-100 file:px-4 file:py-3 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-200 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:file:bg-gray-800 dark:file:text-gray-200">

                <p class="mt-1.5 text-xs text-gray-500">Format PDF/DOC/DOCX, maksimal 10 MB</p>

                @error('document')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-blue-600">
                    Perbarui
                </button>

                <a href="{{ route('expenses.show', $expense->id) }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-white/[0.03] dark:text-gray-400">
                    Batal
                </a>
            </div>

        </form>
    </div>

    <script>
        // Mengisi alamat dan tautan Google Maps berdasarkan laporan insiden
        const select = document.getElementById('incident_select');
        const addr = document.getElementById('incident_address');
        const map = document.getElementById('incident_map');

        function syncAddress() {
            const opt = select.options[select.selectedIndex];

            addr.value = opt ? (opt.dataset.address || '') : '';

            if (opt && opt.dataset.lat && opt.dataset.lng) {
                map.href = `https://www.google.com/maps?q=${opt.dataset.lat},${opt.dataset.lng}`;
                map.classList.remove('hidden');
            } else {
                map.classList.add('hidden');
                map.removeAttribute('href');
            }
        }

        select.addEventListener('change', syncAddress);
        syncAddress();

        // Pratinjau foto
        const photo = document.getElementById('photo');
        const wrap = document.getElementById('photo_preview_wrap');
        const img = document.getElementById('photo_preview');

        photo.addEventListener('change', () => {
            const file = photo.files[0];

            if (file && file.size > 4 * 1024 * 1024) {
                alert('Ukuran foto maksimal 4 MB.');
                photo.value = '';
                wrap.classList.add('hidden');
                return;
            }

            if (file) {
                img.src = URL.createObjectURL(file);
                wrap.classList.remove('hidden');
            } else {
                wrap.classList.add('hidden');
            }
        });

        // Validasi ukuran dokumen
        document.getElementById('document').addEventListener('change', function () {
            const file = this.files[0];

            if (file && file.size > 10 * 1024 * 1024) {
                alert('Ukuran dokumen maksimal 10 MB.');
                this.value = '';
            }
        });
    </script>
@endsection
