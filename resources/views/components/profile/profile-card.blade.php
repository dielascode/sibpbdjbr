@props(['user'])

<div class="mb-6 rounded-2xl border border-gray-200 p-5 lg:p-6 dark:border-gray-800">
    <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">
        <div class="flex w-full flex-col items-start gap-5 sm:flex-row sm:items-center">
            <div class="size-20 shrink-0 overflow-hidden rounded-full border border-gray-200 dark:border-gray-800">
                <img src="{{ $user->avatar_url }}" class="size-20 object-cover" alt="{{ $user->name }}" />
            </div>

            <div class="text-start">
                <div class="mb-1.5 flex flex-wrap items-center gap-2.5">
                    <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                        {{ $user->name }}
                    </h4>
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $user->roleBadgeClass() }}">
                        {{ $user->roleLabel() }}
                    </span>
                </div>

                <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:gap-3">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-300">
                        {{ $user->position ?: 'Petugas / Operator BPBD' }}
                    </p>
                    <div class="hidden h-3.5 w-px bg-gray-300 sm:block dark:bg-gray-700"></div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ $user->divisionLabel() }}
                    </p>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            @if(Route::has($user->dashboardRoute()))
                <a href="{{ route($user->dashboardRoute()) }}"
                    class="shadow-theme-xs inline-flex h-10 items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                    Dashboard Kerja
                </a>
            @endif

            @if($user->role === 'super_admin')
                <a href="{{ url('/admin') }}"
                    class="shadow-theme-xs inline-flex h-10 items-center justify-center gap-2 rounded-lg border border-purple-200 bg-purple-50 px-4 py-2.5 text-sm font-medium text-purple-700 hover:bg-purple-100 dark:border-purple-500/20 dark:bg-purple-500/15 dark:text-purple-300">
                    Panel Admin
                </a>
            @endif

            <button type="button" @click="isProfileInfoModal = true"
                class="bg-brand-500 hover:bg-brand-600 shadow-theme-xs inline-flex h-10 items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-medium text-white">
                <svg class="fill-current" width="18" height="18" viewBox="0 0 18 18" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M15.0911 2.78206C14.2125 1.90338 12.7878 1.90338 11.9092 2.78206L4.57524 10.116C4.26682 10.4244 4.0547 10.8158 3.96468 11.2426L3.31231 14.3352C3.25997 14.5833 3.33653 14.841 3.51583 15.0203C3.69512 15.1996 3.95286 15.2761 4.20096 15.2238L7.29355 14.5714C7.72031 14.4814 8.11172 14.2693 8.42013 13.9609L15.7541 6.62695C16.6327 5.74827 16.6327 4.32365 15.7541 3.44497L15.0911 2.78206ZM12.9698 3.84272C13.2627 3.54982 13.7376 3.54982 14.0305 3.84272L14.6934 4.50563C14.9863 4.79852 14.9863 5.2734 14.6934 5.56629L14.044 6.21573L12.3204 4.49215L12.9698 3.84272ZM11.2597 5.55281L5.6359 11.1766C5.53309 11.2794 5.46238 11.4099 5.43238 11.5522L5.01758 13.5185L6.98394 13.1037C7.1262 13.0737 7.25666 13.003 7.35947 12.9002L12.9833 7.27639L11.2597 5.55281Z" />
                </svg>
                Edit Profil
            </button>
        </div>
    </div>
</div>