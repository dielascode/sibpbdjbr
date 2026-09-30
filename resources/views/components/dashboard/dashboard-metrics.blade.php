<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">

    {{-- Total Kejadian --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
        <div class="flex items-center justify-center w-12 h-12 bg-gray-100 rounded-xl dark:bg-gray-800">
            {{-- icon --}}
        </div>

        <div class="flex items-end justify-between mt-5">
            <div>
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    Total Kejadian
                </span>

                <h4 class="mt-2 font-bold text-gray-800 text-title-sm dark:text-white/90">
                    {{ $totalDisasters }}
                </h4>
            </div>
        </div>
    </div>


    {{-- Kejadian Bulan Ini --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
        <div class="flex items-center justify-center w-12 h-12 bg-gray-100 rounded-xl dark:bg-gray-800">
            {{-- icon --}}
        </div>

        <div class="flex items-end justify-between mt-5">
            <div>
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    Bulan Ini
                </span>

                <h4 class="mt-2 font-bold text-gray-800 text-title-sm dark:text-white/90">
                    {{ $monthlyDisasters }}
                </h4>
            </div>
        </div>
    </div>


    {{-- Sedang Ditangani --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
        <div class="flex items-center justify-center w-12 h-12 bg-gray-100 rounded-xl dark:bg-gray-800">
            {{-- icon --}}
        </div>

        <div class="flex items-end justify-between mt-5">
            <div>
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    Sedang Ditangani
                </span>

                <h4 class="mt-2 font-bold text-gray-800 text-title-sm dark:text-white/90">
                    {{ $activeDisasters }}
                </h4>
            </div>
        </div>
    </div>


    {{-- Stok Logistik --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
        <div class="flex items-center justify-center w-12 h-12 bg-gray-100 rounded-xl dark:bg-gray-800">
            {{-- icon --}}
        </div>

        <div class="flex items-end justify-between mt-5">
            <div>
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    Stok Logistik
                </span>

                <h4 class="mt-2 font-bold text-gray-800 text-title-sm dark:text-white/90">
                    {{ $totalStock }}
                </h4>
            </div>
        </div>
    </div>

</div>
