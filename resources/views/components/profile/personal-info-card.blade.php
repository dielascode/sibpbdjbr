@props(['user'])

<div class="mb-6 rounded-2xl border border-gray-200 p-5 lg:p-6 dark:border-gray-800">
    <h4 class="mb-6 text-lg font-semibold text-gray-800 dark:text-white/90">
        Informasi Kepegawaian & Kontak
    </h4>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-7">
        <div>
            <p class="mb-1.5 text-xs leading-normal text-gray-500 dark:text-gray-400">
                Nama Lengkap
            </p>
            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                {{ $user->name }}
            </p>
        </div>

        <div>
            <p class="mb-1.5 text-xs leading-normal text-gray-500 dark:text-gray-400">
                NIP Pegawai
            </p>
            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                {{ $user->nip ?: '-' }}
            </p>
        </div>

        <div>
            <p class="mb-1.5 text-xs leading-normal text-gray-500 dark:text-gray-400">
                Alamat Email
            </p>
            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                {{ $user->email }}
            </p>
        </div>

        <div>
            <p class="mb-1.5 text-xs leading-normal text-gray-500 dark:text-gray-400">
                Nomor HP / WhatsApp Aktif
            </p>
            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                {{ $user->phone_number ?: '-' }}
            </p>
        </div>

        <div>
            <p class="mb-1.5 text-xs leading-normal text-gray-500 dark:text-gray-400">
                Jabatan
            </p>
            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                {{ $user->position ?: '-' }}
            </p>
        </div>

        <div>
            <p class="mb-1.5 text-xs leading-normal text-gray-500 dark:text-gray-400">
                Role Hak Akses (Terkunci)
            </p>
            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                {{ $user->roleLabel() }} <span class="text-xs text-gray-400">({{ $user->role }})</span>
            </p>
        </div>

        <div class="sm:col-span-2 lg:col-span-3">
            <p class="mb-1.5 text-xs leading-normal text-gray-500 dark:text-gray-400">
                Unit / Bidang Kerja
            </p>
            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                {{ $user->divisionLabel() }}
            </p>
        </div>
    </div>
</div>