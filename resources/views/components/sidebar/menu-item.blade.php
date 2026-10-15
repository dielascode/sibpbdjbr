@php
    $hasChildren = isset($item['subItems']) && count($item['subItems']) > 0;
    $hasPath = isset($item['path']);
    $isLogistik = ($item['name'] ?? '') === 'Logistik';
@endphp

@if ($hasChildren)

    {{-- Menu yang memiliki submenu --}}
    <div
        x-data="{ open: false }"
        class="relative"
    >

        @if ($isLogistik && $hasPath)

            {{-- Khusus Logistik: nama menu membuka Dashboard --}}
            <div class="flex items-center w-full">

                <a
                    href="{{ $item['path'] }}"
                    class="menu-item group flex-1"
                    @click="openSubmenus['{{ $groupIndex }}-{{ $itemIndex }}'] = true"
                >
                    <div class="flex items-center gap-3">

                        @if (isset($item['icon']))
                            <span class="menu-item-icon">
                                {!! \App\Helpers\MenuHelper::getIconSvg($item['icon']) !!}
                            </span>
                        @endif

                        <span class="menu-item-text">
                            {{ $item['name'] }}
                        </span>

                    </div>
                </a>

                {{-- Panah untuk membuka submenu --}}
                <button
                    type="button"
                    @click="open = !open"
                    class="menu-item-arrow flex items-center justify-center shrink-0"
                    aria-label="Buka atau tutup submenu Logistik"
                    :aria-expanded="open.toString()"
                >
                    <svg
                        class="transition-transform duration-200"
                        :class="{ 'rotate-180': open }"
                        width="20"
                        height="20"
                        viewBox="0 0 20 20"
                        fill="none"
                    >
                        <path
                            d="M5 7.5L10 12.5L15 7.5"
                            stroke="currentColor"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </button>

            </div>

        @else

            {{-- Menu bersubmenu lainnya tetap seperti semula --}}
            <button
                type="button"
                @click="open = !open"
                class="menu-item group w-full"
            >
                <div class="flex items-center gap-3">

                    @if (isset($item['icon']))
                        <span class="menu-item-icon">
                            {!! \App\Helpers\MenuHelper::getIconSvg($item['icon']) !!}
                        </span>
                    @endif

                    <span class="menu-item-text">
                        {{ $item['name'] }}
                    </span>

                </div>

                <svg
                    class="menu-item-arrow transition-transform duration-200"
                    :class="{ 'rotate-180': open }"
                    width="20"
                    height="20"
                    viewBox="0 0 20 20"
                    fill="none"
                >
                    <path
                        d="M5 7.5L10 12.5L15 7.5"
                        stroke="currentColor"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>
            </button>

        @endif

        {{-- Render submenu cukup satu kali --}}
        <div
            x-show="open"
            x-collapse
            class="mt-1 ml-8 space-y-1"
        >
            @foreach ($item['subItems'] as $child)
                @include('components.sidebar.menu-item', [
                    'item' => $child
                ])
            @endforeach
        </div>

    </div>

@elseif ($hasPath)

    {{-- Menu biasa --}}
    <a
        href="{{ $item['path'] }}"
        class="menu-item group"
        @if(request()->url() === $item['path'])
            aria-current="page"
        @endif
    >
        <div class="flex items-center gap-3">

            @if (isset($item['icon']))
                <span class="menu-item-icon">
                    {!! \App\Helpers\MenuHelper::getIconSvg($item['icon']) !!}
                </span>
            @endif

            <span class="menu-item-text">
                {{ $item['name'] }}
            </span>

        </div>
    </a>

@endif
