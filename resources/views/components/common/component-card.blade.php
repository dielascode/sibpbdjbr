@props([
    'title',
    'desc' => '',
])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]']) }}>

    {{-- Card Header --}}
    <div class="flex items-center justify-between border-b border-gray-200 px-6 py-5 dark:border-gray-800">

        <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
            {{ $title ?? '' }}
        </h3>

        @isset($headerActions)
            <div class="flex items-center gap-2">
                {{ $headerActions }}
            </div>
        @endisset

    </div>

    {{-- Card Content --}}
    <div class="p-6">
        {{ $slot }}
    </div>

</div>
