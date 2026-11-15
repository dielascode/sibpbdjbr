@php
    use App\Helpers\MenuHelper;

    $role = auth()->user()?->role;

    $dashboardRoute = match ($role) {
        'admin_praben'   => 'prabencana.index',
        'admin_logistik' => 'logistic.dashboard',
        'admin_pusdalop' => 'incident_reports.index', // Pusdalop tanpa beranda
        default          => 'admin.dashboard',        // super_admin
    };
    
    $dashboardPath = route($dashboardRoute, [], false); // path relatif, mis. /superadmin/prabencana

    $ownerKeywords = [
        'admin_praben'   => ['prabencana', 'destana', 'kencana', 'pestana', 'spab'],
        'admin_pusdalop' => ['pusdalop', 'insiden', 'kejadian', 'call center', 'berita', 'news', 'edukasi'],
        'admin_logistik' => ['logistik', 'logistic', 'barang', 'penerimaan', 'pengeluaran', 'stok', 'gudang'],
        'super_admin'    => ['pengguna', 'user', 'tools', 'manajemen'],
    ];

    $isVisible = function (array $entry, string $groupTitle = '') use ($role, $ownerKeywords) {
        // a) kalau ada 'roles' di MenuHelper, itu yang dipakai
        if (isset($entry['roles'])) {
            return in_array($role, $entry['roles'], true);
        }

        // b) fallback: cocokkan kata kunci
        $label      = mb_strtolower($entry['name'] ?? '');
        $groupLabel = mb_strtolower($groupTitle);

        foreach ($ownerKeywords as $owner => $words) {
            foreach ($words as $word) {
                if (str_contains($label, $word) || str_contains($groupLabel, $word)) {
                    return $role === 'super_admin'
                        || $role === $owner
                        || ($owner === 'admin_logistik' && $role === 'kepala_logistik');
                }
            }
        }

        return true;
    };

    // ============================================================
    // 3. SARING MENU (indeks dirapikan ulang karena dipakai Alpine)
    // ============================================================
    $menuGroups = [];

    foreach (MenuHelper::getMenuGroups() as $group) {
        $items = [];

        foreach ($group['items'] as $item) {
            // Menu Dashboard: disembunyikan untuk Pusdalop (tidak punya beranda),
            // untuk role lain diarahkan ke dashboard divisinya
            if (mb_strtolower($item['name'] ?? '') === 'dashboard') {
                if ($role !== 'admin_pusdalop') {
                    $item['path'] = $dashboardPath;
                    $items[] = $item;
                }
                continue;
            }

            if ($isVisible($item, $group['title'] ?? '')) {
                $items[] = $item;
            }
        }

        // Grup yang itemnya kosong tidak ditampilkan
        if (!empty($items)) {
            $group['items'] = $items;
            $menuGroups[]   = $group;
        }
    }

    // Get current path
    $currentPath = request()->path();
@endphp

<aside id="sidebar"
    class="fixed flex flex-col mt-0 top-0 px-5 start-0 bg-navy-900 text-white h-screen transition-all duration-300 ease-in-out z-99999 ltr:border-r rtl:border-l border-navy-700 w-[90px] [.sidebar-expanded_&]:min-w-[290px]"
    x-data="{
        openSubmenus: {},
        init() {
            // Auto-open Dashboard menu on page load
            this.initializeActiveMenus();
        },

        initializeActiveMenus() {
            @foreach ($menuGroups as $groupIndex => $menuGroup)
                @foreach ($menuGroup['items'] as $itemIndex => $item)

                    @if (auth()->user()?->role === 'admin_praben' && ($item['name'] ?? '') === 'Prabencana')
                        this.openSubmenus['{{ $groupIndex }}-{{ $itemIndex }}'] = true;
                    @endif

                    @if (isset($item['path']))
                        if (this.isActive(@js($item['path']))) {
                            this.openSubmenus['{{ $groupIndex }}-{{ $itemIndex }}'] = true;
                        }
                    @endif

                    @if (isset($item['subItems']))
                        @foreach ($item['subItems'] as $subItem)
                            @if (isset($subItem['path']))
                                if (this.isActive(@js($subItem['path']))) {
                                    this.openSubmenus['{{ $groupIndex }}-{{ $itemIndex }}'] = true;
                                }
                            @endif

                            @if (isset($subItem['subItems']))
                                @foreach ($subItem['subItems'] as $child)
                                    @if (isset($child['path']))
                                        if (this.isActive(@js($child['path']))) {
                                            this.openSubmenus['{{ $groupIndex }}-{{ $itemIndex }}'] = true;
                                        }
                                    @endif
                                @endforeach
                            @endif
                        @endforeach
                    @endif

                @endforeach
            @endforeach
        },

        toggleSubmenu(groupIndex, itemIndex) {
            const key = groupIndex + '-' + itemIndex;
            const newState = !this.openSubmenus[key];

            if (newState) {
                this.openSubmenus = {};
            }

            this.openSubmenus[key] = newState;
        },
        
        isSubmenuOpen(groupIndex, itemIndex) {
            const key = groupIndex + '-' + itemIndex;
            return this.openSubmenus[key] || false;
        },
        
        isActive(path) {
            const currentPath = window.location.pathname.replace(/\/+$/, '');
            const targetPath  = new URL(path, window.location.origin).pathname.replace(/\/+$/, '');

            return currentPath === targetPath || currentPath.startsWith(targetPath + '/');
        }
    }"
    :class="{
        'translate-x-0': $store.sidebar.isMobileOpen,
        'max-xl:-translate-x-full max-xl:rtl:translate-x-full': !$store.sidebar.isMobileOpen
    }"
    @mouseenter="if (!$store.sidebar.isExpanded) $store.sidebar.setHovered(true)"
    @mouseleave="$store.sidebar.setHovered(false)">
    
    <!-- Logo Section -->
    <div class="pt-8 pb-7 flex items-center gap-2"
        :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'justify-center' : 'justify-between'">

        {{-- Logo mengarah ke dashboard sesuai divisi --}}
        <a href="{{ $dashboardPath }}" class="flex items-center">
            <div class="hidden [.sidebar-expanded_&]:block">
                <span class="text-2xl font-bold text-white">
                    SI-<span class="text-brand-400">BPBD</span>
                </span>
            </div>

            <div class="block [.sidebar-expanded_&]:hidden">
                <span class="text-xl font-bold text-brand-400">
                    SI
                </span>
            </div>
        </a>

    </div>

    <!-- Navigation Menu -->
    <div class="flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar">
        <nav class="mb-6">
            <div class="flex flex-col gap-4">
                @foreach ($menuGroups as $groupIndex => $menuGroup)
                    <div>
                        <!-- Menu Group Title -->
                        <h2 class="mb-4 text-xs uppercase flex leading-[20px] text-gray-400"
                            :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'lg:justify-center' : 'justify-start'">
                            
                            <template x-if="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen">
                                <span>{{ __($menuGroup['title']) }}</span>
                            </template>
                            
                            <template x-if="!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M4.25 12C4.25 11.5858 4.58579 11.25 5 11.25H19C19.4142 11.25 19.75 11.5858 19.75 12C19.75 12.4142 19.4142 12.75 19 12.75H5C4.58579 12.75 4.25 12.4142 4.25 12Z"
                                        fill="currentColor" />
                                </svg>
                            </template>
                        </h2>

                        <!-- Menu Items -->
                        <ul class="flex flex-col gap-1">
                            @foreach ($menuGroup['items'] as $itemIndex => $item)
                                <li>
                                    @if (isset($item['subItems']))
                                        @if (in_array($item['name'] ?? '', ['Logistik', 'Prabencana'], true) && isset($item['path']))
                                            <div class="menu-item group w-full flex items-center"
                                                :class="isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) ? 'menu-item-active' : 'menu-item-inactive'">
                                                
                                                <a href="{{ $item['path'] }}" class="flex items-center gap-3 flex-1 min-w-0 text-left">
                                                    <span :class="isActive('{{ $item['path'] }}') ? 'menu-item-icon-active' : 'menu-item-icon-inactive'">
                                                        {!! MenuHelper::getIconSvg($item['icon']) !!}
                                                    </span>

                                                    <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">
                                                        {{ $item['name'] }}
                                                    </span>
                                                </a>

                                                <button type="button" class="flex items-center justify-center w-7 h-8 shrink-0"
                                                    @click.stop="toggleSubmenu({{ $groupIndex }}, {{ $itemIndex }})"
                                                    aria-label="Buka atau tutup submenu {{ $item['name'] }}"
                                                    :aria-expanded="isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }})">
                                                    
                                                    <svg class="w-4 h-4 transition-transform duration-200"
                                                        :class="{ 'rotate-180': isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) }"
                                                        viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd"
                                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 011.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                            clip-rule="evenodd" />
                                                    </svg>
                                                </button>
                                            </div>
                                        @else
                                            <button type="button" class="menu-item group w-full"
                                                :class="isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) ? 'menu-item-active' : 'menu-item-inactive'"
                                                @click="toggleSubmenu({{ $groupIndex }}, {{ $itemIndex }})"
                                                aria-label="Buka atau tutup menu {{ $item['name'] }}"
                                                :aria-expanded="isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }})">
                                                
                                                <span :class="isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) ? 'menu-item-icon-active' : 'menu-item-icon-inactive'">
                                                    {!! MenuHelper::getIconSvg($item['icon']) !!}
                                                </span>

                                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                                                    class="menu-item-text flex flex-1 items-center justify-between gap-2">
                                                    {{ __($item['name']) }}
                                                    <svg class="h-4 w-4 shrink-0 transition-transform duration-200"
                                                        :class="{ 'rotate-180': isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) }"
                                                        viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd"
                                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 011.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                            clip-rule="evenodd" />
                                                    </svg>
                                                </span>
                                            </button>
                                        @endif

                                        <!-- Submenu -->
                                        <div x-show="isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) && ($store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen)" x-collapse>
                                            <ul class="mt-2 space-y-1 ltr:ml-9 rtl:mr-9">
                                                @foreach ($item['subItems'] as $subIndex => $subItem)
                                                    <li>
                                                        @if (isset($subItem['subItems']))
                                                            {{-- Nested submenu --}}
                                                            <div
                                                                x-data="{ open: false }"
                                                                x-init="open = @js(array_column($subItem['subItems'], 'path')).some(path => isActive(path))">
                                                                <button type="button" @click="open = !open" class="menu-dropdown-item w-full">
                                                                    <span>
                                                                        {{ __($subItem['name']) }}
                                                                    </span>
                                                                    <svg class="ltr:ml-auto rtl:mr-auto w-4 h-4 transition-transform"
                                                                        :class="{ 'rotate-180': open }"
                                                                        viewBox="0 0 20 20" fill="currentColor">
                                                                        <path fill-rule="evenodd"
                                                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                                            clip-rule="evenodd" />
                                                                    </svg>
                                                                </button>

                                                                {{-- Level 2 --}}
                                                                <div x-show="open" x-collapse>
                                                                    <ul class="mt-1 space-y-1 ltr:ml-4 rtl:mr-4">
                                                                        @foreach ($subItem['subItems'] as $child)
                                                                            <li>
                                                                                <a href="{{ $child['path'] }}" class="menu-dropdown-item"
                                                                                    :class="isActive('{{ $child['path'] }}') ? 'menu-dropdown-item-active' : 'menu-dropdown-item-inactive'">
                                                                                    {{ __($child['name']) }}
                                                                                </a>
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        @else
                                                            {{-- Menu biasa --}}
                                                            <a href="{{ $subItem['path'] }}" class="menu-dropdown-item"
                                                                :class="isActive('{{ $subItem['path'] }}') ? 'menu-dropdown-item-active' : 'menu-dropdown-item-inactive'">
                                                                {{ __($subItem['name']) }}
                                                            </a>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @else
                                        <!-- Simple Menu Item -->
                                        <a href="{{ $item['path'] }}" class="menu-item group"
                                            :class="[
                                                isActive('{{ $item['path'] }}') ? 'menu-item-active' : 'menu-item-inactive',
                                                (!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'xl:justify-start'
                                            ]">
                                            
                                            <!-- Left Icon -->
                                            <span :class="isActive('{{ $item['path'] }}') ? 'menu-item-icon-active' : 'menu-item-icon-inactive'">
                                                {!! MenuHelper::getIconSvg($item['icon']) !!}
                                            </span>

                                            <!-- Item Text -->
                                            <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text flex items-center gap-2">
                                                {{ __($item['name']) }}
                                                @if (!empty($item['new']))
                                                    <span class="ltr:ml-2 rtl:mr-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-brand-500 text-white">
                                                        {{ __('new') }}
                                                    </span>
                                                @endif
                                            </span>
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </nav>

        <!-- Sidebar Widget -->
        <div class="hidden [.sidebar-expanded_&]:block mt-auto">
            @include('layouts.sidebar-widget')
        </div>
    </div>
</aside>
@php


    $role = auth()->user()?->role;

    $dashboardRoute = match ($role) {
        'admin_praben'   => 'prabencana.index',
        'admin_logistik' => 'logistic.dashboard',
        'admin_pusdalop' => 'incident_reports.index',
        'kepala_logistik' => 'logistic.dashboard',
        default          => 'admin.dashboard',
    };
    
    $dashboardPath = route($dashboardRoute, [], false);

    // Urutan disesuaikan: Kencana, Destana, SPAB, Pestana
    $ownerKeywords = [
        'admin_praben'   => ['prabencana', 'kencana', 'destana', 'spab', 'pestana'],
        'admin_pusdalop' => ['pusdalop', 'insiden', 'kejadian', 'call center', 'berita', 'news', 'edukasi'],
        'admin_logistik' => ['logistik', 'logistic', 'barang', 'penerimaan', 'pengeluaran', 'stok', 'gudang'],
        'super_admin'    => ['pengguna', 'user', 'tools', 'manajemen'],
    ];

    $isVisible = function (array $entry, string $groupTitle = '') use ($role, $ownerKeywords) {
        if (isset($entry['roles'])) return in_array($role, $entry['roles'], true);

        $label = mb_strtolower($entry['name'] ?? '');
        $groupLabel = mb_strtolower($groupTitle);

        foreach ($ownerKeywords as $owner => $words) {
            foreach ($words as $word) {
                if (str_contains($label, $word) || str_contains($groupLabel, $word)) {
                    return $role === 'super_admin'
                        || $role === $owner
                        || ($owner === 'admin_logistik' && $role === 'kepala_logistik');
                }
            }
        }
        return true;
    };

    $menuGroups = [];
    foreach (MenuHelper::getMenuGroups() as $group) {
        $items = [];
        foreach ($group['items'] as $item) {
            if (mb_strtolower($item['name'] ?? '') === 'dashboard') {
                if ($role !== 'admin_pusdalop') {
                    $item['path'] = $dashboardPath;
                    $items[] = $item;
                }
                continue;
            }
            if ($isVisible($item, $group['title'] ?? '')) $items[] = $item;
        }
        if (!empty($items)) {
            $group['items'] = $items;
            $menuGroups[]   = $group;
        }
    }
@endphp

<aside id="sidebar"
    class="fixed flex flex-col mt-0 top-0 px-5 start-0 bg-navy-900 text-white h-screen transition-all duration-300 ease-in-out z-99999 ltr:border-r rtl:border-l border-navy-700 w-[90px] [.sidebar-expanded_&]:min-w-[290px]"
    x-data="{
        openSubmenus: {},
        init() { this.initializeActiveMenus(); },
        initializeActiveMenus() {
            @foreach ($menuGroups as $groupIndex => $menuGroup)
                @foreach ($menuGroup['items'] as $itemIndex => $item)
                    @if (auth()->user()?->role === 'admin_praben' && ($item['name'] ?? '') === 'Prabencana')
                        this.openSubmenus['{{ $groupIndex }}-{{ $itemIndex }}'] = true;
                    @endif
                    @if (isset($item['path']))
                        if (this.isActive(@js($item['path']))) this.openSubmenus['{{ $groupIndex }}-{{ $itemIndex }}'] = true;
                    @endif
                    @if (isset($item['subItems']))
                        @foreach ($item['subItems'] as $subItem)
                            @if (isset($subItem['path']))
                                if (this.isActive(@js($subItem['path']))) this.openSubmenus['{{ $groupIndex }}-{{ $itemIndex }}'] = true;
                            @endif
                            @if (isset($subItem['subItems']))
                                @foreach ($subItem['subItems'] as $child)
                                    @if (isset($child['path']))
                                        if (this.isActive(@js($child['path']))) this.openSubmenus['{{ $groupIndex }}-{{ $itemIndex }}'] = true;
                                    @endif
                                @endforeach
                            @endif
                        @endforeach
                    @endif
                @endforeach
            @endforeach
        },
        toggleSubmenu(groupIndex, itemIndex) {
            const key = groupIndex + '-' + itemIndex;
            const newState = !this.openSubmenus[key];
            if (newState) this.openSubmenus = {};
            this.openSubmenus[key] = newState;
        },
        isSubmenuOpen(groupIndex, itemIndex) {
            return this.openSubmenus[groupIndex + '-' + itemIndex] || false;
        },
        isActive(path) {
            const currentPath = window.location.pathname.replace(/\/+$/, '');
            const targetPath  = new URL(path, window.location.origin).pathname.replace(/\/+$/, '');
            return currentPath === targetPath || currentPath.startsWith(targetPath + '/');
        }
    }"
    :class="{ 'translate-x-0': $store.sidebar.isMobileOpen, 'max-xl:-translate-x-full max-xl:rtl:translate-x-full': !$store.sidebar.isMobileOpen }"
    @mouseenter="if (!$store.sidebar.isExpanded) $store.sidebar.setHovered(true)"
    @mouseleave="$store.sidebar.setHovered(false)">
    
    <!-- Logo Section -->
    <div class="pt-8 pb-7 flex items-center gap-2" :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'justify-center' : 'justify-between'">
        <a href="{{ $dashboardPath }}" class="flex items-center">
            <div class="hidden [.sidebar-expanded_&]:block">
                <span class="text-2xl font-bold text-white">SI-<span class="text-brand-400">BPBD</span></span>
            </div>
            <div class="block [.sidebar-expanded_&]:hidden">
                <span class="text-xl font-bold text-brand-400">SI</span>
            </div>
        </a>
    </div>

    <!-- Navigation Menu -->
    <div class="flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar">
        <nav class="mb-6">
            <div class="flex flex-col gap-4">
                @foreach ($menuGroups as $groupIndex => $menuGroup)
                    <div>
                        <!-- Menu Group Title -->
                        <h2 class="mb-4 text-xs uppercase flex leading-[20px] text-gray-400" :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'lg:justify-center' : 'justify-start'">
                            <template x-if="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen">
                                <span>{{ __($menuGroup['title']) }}</span>
                            </template>
                            <template x-if="!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M4.25 12C4.25 11.5858 4.58579 11.25 5 11.25H19C19.4142 11.25 19.75 11.5858 19.75 12C19.75 12.4142 19.4142 12.75 19 12.75H5C4.58579 12.75 4.25 12.4142 4.25 12Z" fill="currentColor" /></svg>
                            </template>
                        </h2>

                        <!-- Menu Items -->
                        <ul class="flex flex-col gap-1">
                            @foreach ($menuGroup['items'] as $itemIndex => $item)
                                <li>
                                    @if (isset($item['subItems']))
                                        @if (in_array($item['name'] ?? '', ['Logistik', 'Prabencana'], true) && isset($item['path']))
                                            <div class="menu-item group w-full flex items-center" :class="isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) ? 'menu-item-active' : 'menu-item-inactive'">
                                                <a href="{{ $item['path'] }}" class="flex items-center gap-3 flex-1 min-w-0 text-left">
                                                    <span :class="isActive('{{ $item['path'] }}') ? 'menu-item-icon-active' : 'menu-item-icon-inactive'">
                                                        {!! MenuHelper::getIconSvg($item['icon']) !!}
                                                    </span>
                                                    <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">{{ $item['name'] }}</span>
                                                </a>
                                                <button type="button" class="flex items-center justify-center w-7 h-8 shrink-0" @click.stop="toggleSubmenu({{ $groupIndex }}, {{ $itemIndex }})" :aria-expanded="isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }})">
                                                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) }" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 011.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                    </svg>
                                                </button>
                                            </div>
                                        @else
                                            <button type="button" class="menu-item group w-full" :class="isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) ? 'menu-item-active' : 'menu-item-inactive'" @click="toggleSubmenu({{ $groupIndex }}, {{ $itemIndex }})">
                                                <span :class="isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) ? 'menu-item-icon-active' : 'menu-item-icon-inactive'">
                                                    {!! MenuHelper::getIconSvg($item['icon']) !!}
                                                </span>
                                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text flex flex-1 items-center justify-between gap-2">
                                                    {{ __($item['name']) }}
                                                    <svg class="h-4 w-4 shrink-0 transition-transform duration-200" :class="{ 'rotate-180': isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) }" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 011.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                    </svg>
                                                </span>
                                            </button>
                                        @endif

                                        <!-- Submenu -->
                                        <div x-show="isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) && ($store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen)" x-collapse>
                                            <ul class="mt-2 space-y-1 ltr:ml-9 rtl:mr-9">
                                                @foreach ($item['subItems'] as $subItem)
                                                    <li>
                                                        @if (isset($subItem['subItems']))
                                                            <div
                                                                x-data="{ open: false }"
                                                                x-init="open = @js(array_column($subItem['subItems'], 'path')).some(path => isActive(path))">
                                                                <button type="button" @click="open = !open" class="menu-dropdown-item w-full">
                                                                    <span>{{ __($subItem['name']) }}</span>
                                                                    <svg class="ltr:ml-auto rtl:mr-auto w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                                    </svg>
                                                                </button>
                                                                <div x-show="open" x-collapse>
                                                                    <ul class="mt-1 space-y-1 ltr:ml-4 rtl:mr-4">
                                                                        @foreach ($subItem['subItems'] as $child)
                                                                            <li>
                                                                                <a href="{{ $child['path'] }}" class="menu-dropdown-item" :class="isActive('{{ $child['path'] }}') ? 'menu-dropdown-item-active' : 'menu-dropdown-item-inactive'">
                                                                                    {{ __($child['name']) }}
                                                                                </a>
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <a href="{{ $subItem['path'] }}" class="menu-dropdown-item" :class="isActive('{{ $subItem['path'] }}') ? 'menu-dropdown-item-active' : 'menu-dropdown-item-inactive'">
                                                                {{ __($subItem['name']) }}
                                                            </a>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @else
                                        <!-- Simple Menu Item -->
                                        <a href="{{ $item['path'] }}" class="menu-item group" :class="[isActive('{{ $item['path'] }}') ? 'menu-item-active' : 'menu-item-inactive', (!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'xl:justify-start']">
                                            <span :class="isActive('{{ $item['path'] }}') ? 'menu-item-icon-active' : 'menu-item-icon-inactive'">
                                                {!! MenuHelper::getIconSvg($item['icon']) !!}
                                            </span>
                                            <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text flex items-center gap-2">
                                                {{ __($item['name']) }}
                                                @if (!empty($item['new']))
                                                    <span class="ltr:ml-2 rtl:mr-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-brand-500 text-white">{{ __('new') }}</span>
                                                @endif
                                            </span>
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </nav>

        <!-- Sidebar Widget -->
        <div class="hidden [.sidebar-expanded_&]:block mt-auto">
            @include('layouts.sidebar-widget')
        </div>
    </div>
</aside>