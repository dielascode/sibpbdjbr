@extends('layouts.app')

@section('content')

    <x-common.page-breadcrumb pageTitle="Ubah Pengeluaran Barang" />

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


        <form action="{{ route('expenses.update', $expense->id) }}" method="POST" class="space-y-5">

            @csrf
            @method('PUT')


            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Nomor Pengeluaran
                </label>

                <p
                    class="rounded-lg border border-gray-300 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    {{ $expense->expen_number }}
                </p>

                <p class="mt-1 text-xs text-gray-500">
                    Nomor pengeluaran dibuat otomatis dan tidak dapat diubah.
                </p>
            </div>


            <div>
                <label for="date" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Tanggal Pengeluaran
                </label>

                <input type="date" name="date" id="date"
                    value="{{ old('date', $expense->date?->format('Y-m-d')) }}" required max="{{ now()->format('Y-m-d') }}"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800">

                @error('date')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>


            <div>
                <label for="incident_reports_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Laporan Insiden
                </label>

                <select name="incident_reports_id" id="incident_reports_id" required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                    <option value="">
                        -- Pilih Laporan Insiden --
                    </option>

                    @foreach ($incidentReports as $incident)
                        <option value="{{ $incident->id }}" @selected(old('incident_reports_id', $expense->incident_reports_id) == $incident->id)>
                            {{ $incident->title ?? 'Laporan #' . $incident->id }}
                        </option>
                    @endforeach

                </select>

                @error('incident_reports_id')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>


            <div>
                <label for="recipient" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Penerima
                </label>

                <input type="text" name="recipient" id="recipient" value="{{ old('recipient', $expense->recipient) }}"
                    maxlength="150" required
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

                <textarea name="desc" id="desc" rows="4"
                    class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('desc', $expense->desc) }}</textarea>

                @error('desc')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>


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

@endsection
