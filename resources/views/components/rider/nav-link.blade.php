@props(['active' => false])

@php
    $base = 'group flex items-center gap-3 rounded-2xl px-3 py-2 text-sm font-bold transition';
    $activeClass = 'bg-orange-50 text-market-orange ring-1 ring-market-orange/15 dark:bg-gray-800 dark:text-orange-200 dark:ring-orange-300/10';
    $inactiveClass = 'text-gray-700 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-200 dark:hover:bg-gray-800';
@endphp

<a {{ $attributes->class([$base, $active ? $activeClass : $inactiveClass]) }}>
    <span class="{{ $active ? 'text-market-orange dark:text-orange-200' : 'text-gray-400 group-hover:text-market-orange dark:text-gray-500 dark:group-hover:text-orange-200' }}">
        @isset($icon){!! $icon !!}@endisset
    </span>
    <span class="truncate">{{ $slot }}</span>
</a>

