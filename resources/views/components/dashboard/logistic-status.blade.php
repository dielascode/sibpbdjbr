<div class="flex items-center justify-center gap-5 px-6 py-3.5 sm:gap-8 sm:py-5">

    <div>
        <p class="mb-1 text-center text-theme-xs text-gray-500 dark:text-gray-400 sm:text-sm">
            Total
        </p>

        <p class="text-base font-semibold text-gray-800 dark:text-white/90 sm:text-lg">
            {{ $totalItems }}
        </p>
    </div>

    <div class="h-7 w-px bg-gray-200 dark:bg-gray-800"></div>

    <div>
        <p class="mb-1 text-center text-theme-xs text-gray-500 dark:text-gray-400 sm:text-sm">
            Tersedia
        </p>

        <p class="text-base font-semibold text-gray-800 dark:text-white/90 sm:text-lg">
            {{ $availableItems }}
        </p>
    </div>

    <div class="h-7 w-px bg-gray-200 dark:bg-gray-800"></div>

    <div>
        <p class="mb-1 text-center text-theme-xs text-gray-500 dark:text-gray-400 sm:text-sm">
            Menipis
        </p>

        <p class="text-base font-semibold text-gray-800 dark:text-white/90 sm:text-lg">
            {{ $lowStockItems }}
        </p>
    </div>

</div>
