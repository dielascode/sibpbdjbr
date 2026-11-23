@auth
<div class="relative flex shrink-0 items-center" x-data="{ isOpen: false }" @click.outside="isOpen = false">
    <!-- User Trigger -->
    <button type="button" @click="isOpen = !isOpen" class="flex items-center text-gray-700 dark:text-gray-400">
        <span class="mr-3 overflow-hidden rounded-full h-11 w-11">
            <img src="/images/user/owner.png" alt="User" class="h-full w-full object-cover" />
        </span>

        <span class="mr-1 block max-w-[160px] truncate font-medium text-theme-sm">
            {{ Auth::user()->name }}
        </span>

        <!-- Chevron -->
        <svg :class="isOpen ? 'rotate-180' : ''" class="transition-transform duration-200 stroke-gray-500"
            width="18" height="18" viewBox="0 0 18 18" fill="none">
            <path d="M4.5 6.75L9 11.25L13.5 6.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
        </svg>
    </button>

    <!-- Dropdown Card -->
    <div x-show="isOpen" x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute right-0 top-full z-50 mt-3 flex w-[260px] flex-col rounded-2xl border border-gray-200 bg-white p-3 shadow-lg dark:border-gray-800 dark:bg-gray-900"
        style="display: none; top: calc(100% + 12px);">

        <!-- User Info -->
        <div class="px-1">
            <span class="block font-medium text-gray-700 text-theme-sm dark:text-gray-300">
                {{ Auth::user()->name }}
            </span>

            <span class="mt-0.5 block text-theme-xs text-gray-500 dark:text-gray-400">
                {{ Auth::user()->email }}
            </span>

            <span class="mt-1.5 inline-block rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-medium text-brand-500">
                {{ Auth::user()->role }}
            </span>
        </div>

        <!-- Menu -->
        <ul class="flex flex-col gap-1 pt-3 pb-3 mt-3 border-t border-b border-gray-200 dark:border-gray-800">
            <!-- Profil -->
            <li>
                <a href="/profile" @click="isOpen = false"
                    class="flex items-center gap-3 px-3 py-2 font-medium text-gray-700 rounded-lg group text-theme-sm hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-white/5">
                    <span class="text-gray-500">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M12 3.5C7.30558 3.5 3.5 7.30558 3.5 12C3.5 14.1526 4.3002 16.1184 5.61936 17.616C6.17279 15.3096 8.24852 13.5955 10.7246 13.5955H13.2746C15.7509 13.5955 17.8268 15.31 18.38 17.6167C19.6996 16.119 20.5 14.153 20.5 12C20.5 7.30558 16.6944 3.5 12 3.5Z"
                                fill="currentColor" />
                            <path
                                d="M2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12Z"
                                stroke="currentColor" stroke-width="1.5" />
                        </svg>
                    </span>

                    Profil Saya
                </a>
            </li>
        </ul>

        <!-- Logout -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" @click="isOpen = false"
                class="flex items-center w-full gap-3 px-3 py-2 mt-2 font-medium text-gray-700 rounded-lg group text-theme-sm hover:bg-red-600 light:text-white-900 dark:hover:bg-white/5">
                <span class="text-white-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </span>
                Keluar
            </button>
        </form>
    </div>
</div>
@else
    <a href="{{ route('login') }}"
        class="inline-flex shrink-0 items-center whitespace-nowrap rounded-lg px-3 py-2 font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-white/5">
        Masuk
    </a>
@endauth