@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Call Center" />

    {{-- Alert Notifikasi Berhasil --}}
    @if (session('success'))
        <div class="mb-4 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-green-800 dark:border-green-800/40 dark:bg-green-500/10 dark:text-green-400">
            <svg class="h-5 w-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Alert Notifikasi Gagal --}}
    @if (session('error'))
        <div class="mb-4 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800 dark:border-red-800/40 dark:bg-red-500/10 dark:text-red-400">
            <svg class="h-5 w-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <span class="text-sm font-medium">{{ session('error') }}</span>
        </div>
    @endif

    <div class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">

        {{-- Header --}}
        <div class="mb-4 flex flex-col gap-2 px-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">

            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                    Call Center Management
                </h3>

                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Kelola data nomor hubungi sistem SIBPBD.
                </p>
            </div>


            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">

                {{-- Search --}}
                <form method="GET" action="{{ route('call_centers.index') }}">

                    <div class="relative">

                        <button type="submit" class="absolute top-1/2 -translate-y-1/2 ltr:left-4 rtl:right-4">

                            <svg class="fill-gray-500 dark:fill-gray-400" width="20" height="20" viewBox="0 0 20 20"
                                fill="none" xmlns="http://www.w3.org/2000/svg">

                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M3.04199 9.37381C3.04199 5.87712 5.87735 3.04218 9.37533 3.04218C12.8733 3.04218 15.7087 5.87712 15.7087 9.37381C15.7087 12.8705 12.8733 15.7055 9.37533 15.7055C5.87735 15.7055 3.04199 12.8705 3.04199 9.37381ZM9.37533 1.54218C5.04926 1.54218 1.54199 5.04835 1.54199 9.37381C1.54199 13.6993 5.04926 17.2055 9.37533 17.2055C11.2676 17.2055 13.0032 16.5346 14.3572 15.4178L17.1773 18.2381C17.4702 18.531 17.945 18.5311 18.2379 18.2382C18.5308 17.9453 18.5309 17.4704 18.2379 17.1775L15.4182 14.3575C16.5367 13.0035 17.2087 11.2671 17.2087 9.37381C17.2087 5.04835 13.7014 1.54218 9.37533 1.54218Z"
                                    fill="" />

                            </svg>

                        </button>

                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama, nomor..."
                            class="h-[42px] w-full rounded-lg border border-gray-300 bg-transparent py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 ltr:pl-[42px] ltr:pr-4 rtl:pr-[42px] rtl:pl-4 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800 xl:w-[250px]" />

                    </div>

                </form>


                {{-- Tambah --}}
                @canedit
                <a href="{{ route('call_centers.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-blue-600">

                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                        xmlns="http://www.w3.org/2000/svg">

                        <path d="M10 4.16669V15.8334M4.16667 10H15.8333" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" />

                    </svg>

                    Tambah Call Center

                </a>
                @endcanedit

            </div>

        </div>


        {{-- Table --}}
        <div class="overflow-hidden">

            <div class="max-w-full overflow-x-auto px-5">

                <table class="w-full min-w-full">

                    <thead>

                        <tr class="border-y border-gray-200 dark:border-gray-700">

                            <th class="px-4 py-3 text-start text-theme-sm font-normal text-gray-500 dark:text-gray-400">
                                #
                            </th>

                            <th class="px-4 py-3 text-start text-theme-sm font-normal text-gray-500 dark:text-gray-400">
                                Nama
                            </th>

                            <th class="px-4 py-3 text-start text-theme-sm font-normal text-gray-500 dark:text-gray-400">
                                Nomor Telepon
                            </th>

                            <th class="px-4 py-3 text-start text-theme-sm font-normal text-gray-500 dark:text-gray-400">
                                Alamat
                            </th>

                            <th class="px-4 py-3 text-start text-theme-sm font-normal text-gray-500 dark:text-gray-400">
                                Diinput Oleh
                            </th>

                            <th class="px-4 py-3 text-start text-theme-sm font-normal text-gray-500 dark:text-gray-400">
                                Terakhir Diperbarui
                            </th>

                            <th class="relative px-4 py-3">
                                <span class="sr-only">Actions</span>
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                        @forelse ($callCenters as $item)
                            <tr>

                                {{-- No --}}
                                <td class="whitespace-nowrap px-4 py-4">

                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $loop->iteration }}
                                    </div>

                                </td>


                                {{-- Nama --}}
                                <td class="whitespace-nowrap px-4 py-4">

                                    <div class="flex items-center">

                                        <div class="h-8 w-8 shrink-0">

                                            <div
                                                class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">

                                                {{ strtoupper(substr($item->name, 0, 1)) }}

                                            </div>

                                        </div>

                                        <div class="ltr:ml-4 rtl:mr-4">

                                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                {{ $item->name }}
                                            </div>

                                        </div>

                                    </div>

                                </td>


                                {{-- Nomor --}}
                                <td class="whitespace-nowrap px-4 py-4">

                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $item->phone_number }}
                                    </div>

                                </td>


                                {{-- Alamat --}}
                                <td class="px-4 py-4">

                                    <div class="max-w-xs text-sm text-gray-500 dark:text-gray-400">
                                        {{ $item->address }}
                                    </div>

                                </td>


                                {{-- User --}}
                                <td class="whitespace-nowrap px-4 py-4">

                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $item->user->name ?? '-' }}
                                    </div>

                                </td>


                                {{-- Updated --}}
                                <td class="whitespace-nowrap px-4 py-4">

                                    <div class="text-sm text-gray-500 dark:text-gray-400">

                                        {{ $item->updated_at ? $item->updated_at->format('d-m-Y H:i') : '-' }}

                                    </div>

                                </td>


                                {{-- Actions --}}
                                <td class="whitespace-nowrap px-4 py-4 text-right text-sm font-medium">

                                    <div class="relative flex justify-center">

                                        <x-common.table-dropdown>

                                            <x-slot name="button">

                                                <button type="button" aria-haspopup="true" aria-expanded="false"
                                                    class="text-gray-500 dark:text-gray-400">

                                                    <svg class="fill-current" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">

                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M5.99902 10.245C6.96552 10.245 7.74902 11.0285 7.74902 11.995V12.005C7.74902 12.9715 6.96552 13.755 5.99902 13.755C5.03253 13.755 4.24902 12.9715 4.24902 12.005V11.995C4.24902 11.0285 5.03253 10.245 5.99902 10.245ZM17.999 10.245C18.9655 10.245 19.749 11.0285 19.749 11.995V12.005C19.749 12.9715 18.9655 13.755 17.999 13.755C17.0325 13.755 16.249 12.9715 16.249 12.005V11.995C16.249 11.0285 17.0325 10.245 17.999 10.245ZM13.749 11.995C13.749 11.0285 12.9655 10.245 11.999 10.245C11.0325 10.245 10.249 11.0285 10.249 11.995V12.005C10.249 12.9715 11.0325 13.755 11.999 13.755C12.9655 13.755 13.749 12.9715 13.749 12.005V11.995Z"
                                                            fill="currentColor" />

                                                    </svg>

                                                </button>

                                            </x-slot>


                                            <x-slot name="content">

                                                {{-- Edit --}}
                                                <a href="{{ route('call_centers.edit', $item->id) }}"
                                                    class="flex w-full rounded-lg px-3 py-2 text-start text-theme-xs font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300">
                                                    Edit
                                                </a>


                                                {{-- Delete --}}
                                                <form action="{{ route('call_centers.destroy', $item->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus data call center ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="flex w-full rounded-lg px-3 py-2 text-start text-theme-xs font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300">
                                                        Hapus
                                                    </button>

                                                </form>

                                            </x-slot>

                                        </x-common.table-dropdown>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">

                                    Belum ada data call center.

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>
@endsection