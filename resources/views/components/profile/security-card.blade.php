<div class="rounded-2xl border border-gray-200 p-5 lg:p-6 dark:border-gray-800">
    <h4 class="mb-5 text-lg font-semibold text-gray-800 dark:text-white/90">
        Keamanan Akun
    </h4>

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <span class="mb-1 block text-base font-medium text-gray-800 dark:text-white/90">
                Kata Sandi
            </span>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Gunakan kata sandi minimal 8 karakter untuk menjaga keamanan akses sistem SI-BPBD.
            </p>
        </div>

        <div class="shrink-0">
            <button type="button" @click="isPasswordModal = true"
                class="shadow-theme-xs flex h-10 items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20" fill="none">
                    <path
                        d="M12.3861 5.08087L14.9182 7.61296M15.6437 3.5917L16.408 4.35603C16.8962 4.84419 16.8962 5.63564 16.408 6.1238L7.83547 14.6963C7.69039 14.8414 7.51182 14.9486 7.31554 15.0083L3.97461 16.0251L4.99141 12.6842C5.05115 12.4879 5.15829 12.3093 5.30337 12.1642L13.8759 3.5917C14.3641 3.10355 15.1555 3.10355 15.6437 3.5917Z"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Ubah Kata Sandi
            </button>
        </div>
    </div>
</div>