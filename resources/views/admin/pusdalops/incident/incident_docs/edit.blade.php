@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Ubah Dokumen Insiden" />

    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('incident_docs.update', $incidentDoc->id) }}" method="POST"
            enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="incident_reports_id"
                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Laporan Insiden
                </label>
                <select name="incident_reports_id" id="incident_reports_id" required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800">
                    <option value="">-- Pilih Laporan Insiden --</option>
                    @foreach ($incidentReports as $report)
                            <option value="{{ $report->id }}"
                                @selected(old('incident_reports_id', $incidentDoc->incident_reports_id) == $report->id)>
                                Kejadian #{{ $report->id }} — {{ $report->date }} — {{ $report->event?->name ?? 'Peristiwa' }} / {{ $report->incident?->name ?? 'Insiden' }}
                            </option>
                        @endforeach
                </select>
            </div>

            <div>
                <label for="user_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Diunggah Oleh
                </label>
                <select name="user_id" id="user_id" required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800">
                    <option value="">-- Pilih Pengguna --</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected(old('user_id', $incidentDoc->user_id) == $user->id)>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Berkas Saat Ini
                </label>
                <a href="{{ asset('storage/' . $incidentDoc->file_path) }}" target="_blank"
                    class="text-sm text-blue-600 underline hover:text-blue-700 dark:text-blue-400">
                    {{ $incidentDoc->file_path }}
                </a>
            </div>

            <div>
                <label for="file_path" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Ganti Berkas (opsional)
                </label>
                <input type="file" name="file_path" id="file_path" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.webp,.gif,.bmp"
                    class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs file:mr-4 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-blue-600 hover:file:bg-blue-100 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800" />
                <p class="mt-1 text-xs text-gray-400">
                    Kosongkan kalau tidak ingin mengganti berkas yang sudah ada.
                </p>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-blue-600">
                    Perbarui
                </button>
                <a href="{{ route('incident_reports.show', $incidentDoc->incident_reports_id) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-white/[0.03] dark:text-gray-400 dark:hover:bg-white/[0.06]">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection