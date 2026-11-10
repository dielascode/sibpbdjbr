@extends('layouts.app')

@section('content')
@php
    $role = auth()->user()->role;

    $isSuperAdmin = $role === 'super_admin';

    $isHead = in_array($role, [
        'kepala_prabencana',
        'kepala_pusdalop',
        'kepala_logistik',
    ], true);
@endphp
<x-common.page-breadcrumb pageTitle="Users" />

<div class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">

    <!-- Header -->
    <div class="flex flex-col gap-2 px-5 mb-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <div>
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                User Management
            </h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Kelola data pengguna sistem SIBPBD.
            </p>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">

            <!-- Search -->
            <form method="GET" action="{{ $isSuperAdmin ? route('user.index') : route('head.users.index') }}">
                <div class="relative">
                    <button
                        type="submit"
                        class="absolute -translate-y-1/2 ltr:left-4 rtl:right-4 top-1/2"
                    >
                        <svg
                            class="fill-gray-500 dark:fill-gray-400"
                            width="20"
                            height="20"
                            viewBox="0 0 20 20"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                fill-rule="evenodd"
                                clip-rule="evenodd"
                                d="M3.04199 9.37381C3.04199 5.87712 5.87735 3.04218 9.37533 3.04218C12.8733 3.04218 15.7087 5.87712 15.7087 9.37381C15.7087 12.8705 12.8733 15.7055 9.37533 15.7055C5.87735 15.7055 3.04199 12.8705 3.04199 9.37381ZM9.37533 1.54218C5.04926 1.54218 1.54199 5.04835 1.54199 9.37381C1.54199 13.6993 5.04926 17.2055 9.37533 17.2055C11.2676 17.2055 13.0032 16.5346 14.3572 15.4178L17.1773 18.2381C17.4702 18.531 17.945 18.5311 18.2379 18.2382C18.5308 17.9453 18.5309 17.4704 18.2379 17.1775L15.4182 14.3575C16.5367 13.0035 17.2087 11.2671 17.2087 15.7055C16.5346 16.5346 17.2087 11.2671 17.2087 9.37381C17.2087 5.04835 13.7014 1.54218 9.37533 1.54218Z"
                                fill=""
                            />
                        </svg>
                    </button>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search user..."
                        class="h-[42px] w-full rounded-lg border border-gray-300 bg-transparent py-2.5 ltr:pl-[42px] ltr:pr-4 rtl:pr-[42px] rtl:pl-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800 xl:w-[250px]"
                    />
                </div>
            </form>

            @if ($isSuperAdmin)
                <!-- Add User -->
                <a
                    href="{{ route('user.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-blue-600"
                >
                    <svg
                        width="20"
                        height="20"
                        viewBox="0 0 20 20"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M10 4.16669V15.8334M4.16667 10H15.8333"
                            stroke="currentColor"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>

                    Tambah User
                </a>
            @endif
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-hidden">
        <div class="max-w-full px-5 overflow-x-auto">
            <table class="w-full min-w-full">

                <thead>
                    <tr class="border-gray-200 border-y dark:border-gray-700">

                        <th class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                            #
                        </th>

                        <th class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                            Name
                        </th>

                        <th class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                            Email
                        </th>

                        <th class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                            Role
                        </th>

                        <th class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                            Registered
                        </th>
                        <th class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                            Status Akun
                        </th>

                        <th class="relative px-4 py-3">
                            <span class="sr-only">Actions</span>
                        </th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                    @forelse ($users as $user)

                        <tr>

                            <!-- No -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ $loop->iteration }}
                                </div>
                            </td>

                            <!-- Name -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center">

                                    <div class="shrink-0 w-8 h-8">
                                        <div class="flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    </div>

                                    <div class="ltr:ml-4 rtl:mr-4">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">
                                            {{ $user->name }}
                                        </div>
                                    </div>

                                </div>
                            </td>

                            <!-- Email -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ $user->email }}
                                </div>
                            </td>

                            <!-- Role -->
                            <td class="px-4 py-4 whitespace-nowrap">

                                @php
                                    $roleLabel = match ($user->role) {
                                        'admin_pusdalop' => 'Admin Pusdalop',
                                        'admin_praben' => 'Admin Prabencana',
                                        'admin_gudang' => 'Admin Logistik',
                                        'admin_logistik' => 'Admin Logistik',

                                        'kepala_prabencana' => 'Kepala Divisi Prabencana',
                                        'kepala_pusdalop' => 'Kepala Divisi Pusdalops',
                                        'kepala_logistik' => 'Kepala Divisi Logistik',
                                        default => $user->role,
                                    };
                                @endphp

                                <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                                    {{ $roleLabel }}
                                </span>

                            </td>

                            <!-- Created At -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ $user->created_at?->format('d M Y') }}
                                </div>
                            </td>
                            <!-- Status Akun -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                @if ($user->is_active ?? true)
                                    <span class="px-2.5 py-1 inline-flex text-xs font-semibold rounded-full bg-green-50 text-green-600 dark:bg-green-500/10 dark:text-green-400">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 inline-flex text-xs font-semibold rounded-full bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-400">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                           
                            <!-- Actions -->
                            <td class="px-4 py-4 text-sm font-medium text-center whitespace-nowrap">

                                @if ($isHead)

                                    {{-- Kepala Divisi hanya dapat mengaktifkan atau menonaktifkan admin --}}
                                    @if ($user->is_active ?? true)

                                        <form
                                            action="{{ route('head.users.deactivate', $user) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menonaktifkan akun {{ addslashes($user->name) }}?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="inline-flex items-center justify-center rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-100 dark:bg-red-500/10 dark:text-red-400"
                                            >
                                                Nonaktifkan
                                            </button>
                                        </form>

                                    @else

                                        <form
                                            action="{{ route('head.users.activate', $user) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin mengaktifkan kembali akun {{ addslashes($user->name) }}?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="inline-flex items-center justify-center rounded-lg bg-green-50 px-3 py-2 text-xs font-semibold text-green-600 hover:bg-green-100 dark:bg-green-500/10 dark:text-green-400"
                                            >
                                                Aktifkan
                                            </button>
                                        </form>

                                    @endif

                                @elseif ($isSuperAdmin)

                                    {{-- Super Admin tetap memiliki fitur Edit dan Delete --}}
                                    <div class="flex justify-center relative">

                                        <x-common.table-dropdown>

                                            <x-slot name="button">
                                                <button
                                                    type="button"
                                                    aria-haspopup="true"
                                                    aria-expanded="false"
                                                    class="text-gray-500 dark:text-gray-400"
                                                >
                                                    <svg
                                                        class="fill-current"
                                                        width="24"
                                                        height="24"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                    >
                                                        <path
                                                            fill-rule="evenodd"
                                                            clip-rule="evenodd"
                                                            d="M5.99902 10.245C6.96552 10.245 7.74902 11.0285 7.74902 11.995V12.005C7.74902 12.9715 6.96552 13.755 5.99902 13.755C5.03253 13.755 4.24902 12.9715 4.24902 12.005V11.995C4.24902 11.0285 5.03253 10.245 5.99902 10.245ZM17.999 10.245C18.9655 10.245 19.749 11.0285 19.749 12.005V11.995C19.749 11.0285 19.749 10.245 17.999 10.245ZM13.749 11.995C13.749 11.0285 12.9655 10.245 11.999 10.245C11.0325 10.245 10.249 11.0285 10.249 11.995V12.005C10.249 12.9715 11.0325 13.755 11.999 13.755C12.9655 13.755 13.749 12.9715 13.749 12.005V11.995Z"
                                                            fill="currentColor"
                                                        />
                                                    </svg>
                                                </button>
                                            </x-slot>

                                            <x-slot name="content">

                                                <a
                                                    href="{{ route('user.edit', $user) }}"
                                                    class="flex w-full px-3 py-2 font-medium text-start text-gray-500 rounded-lg text-theme-xs hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300"
                                                >
                                                    Edit
                                                </a>

                                                <form
                                                    action="{{ route('user.destroy', $user) }}"
                                                    method="POST"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        onclick="return confirm('Yakin ingin menghapus user ini?')"
                                                        class="flex w-full px-3 py-2 font-medium text-start text-gray-500 rounded-lg text-theme-xs hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300"
                                                    >
                                                        Delete
                                                    </button>
                                                </form>

                                            </x-slot>

                                        </x-common.table-dropdown>

                                    </div>

                                @endif

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                Belum ada data user.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>
    </div>

    <!-- Pagination -->
    {{-- @if ($users->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 dark:border-white/[0.05]">
            {{ $users->withQueryString()->links() }}
        </div>
    @endif --}}

</div>


@endsection
