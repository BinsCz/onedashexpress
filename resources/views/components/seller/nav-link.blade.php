@props(['active' => false])

@php
    $base = 'group flex items-center gap-3 rounded-2xl px-3 py-2.5 text-sm font-semibold transition-all duration-200';
    $activeClass = 'bg-orange-50 text-market-red ring-2 ring-orange-200 shadow-sm dark:bg-gray-800 dark:text-red-400 dark:ring-orange-300/20';
    $inactiveClass = 'text-gray-600 hover:bg-orange-50 hover:text-market-red hover:ring-1 hover:ring-orange-100 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-red-400';
@endphp

<a {{ $attributes->class([$base, $active ? $activeClass : $inactiveClass]) }}>
    <span class="{{ $active ? 'text-market-orange dark:text-orange-400' : 'text-gray-400 group-hover:text-market-orange dark:text-gray-500 dark:group-hover:text-orange-400' }}">
        @isset($icon){!! $icon !!}@endisset
    </span>
    <span class="truncate">{{ $slot }}</span>
</a>
