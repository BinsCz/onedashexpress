@props([
    'variant' => 'neutral', // neutral|success|warning|danger|info
])

@php
    $base = 'inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset';
    $variants = [
        'neutral' => 'bg-gray-100 text-gray-700 ring-gray-200 dark:bg-gray-800 dark:text-gray-200 dark:ring-gray-700',
        'success' => 'bg-green-50 text-green-700 ring-green-200 dark:bg-green-900/30 dark:text-green-200 dark:ring-green-700/40',
        'warning' => 'bg-amber-50 text-amber-800 ring-amber-200 dark:bg-amber-900/30 dark:text-amber-200 dark:ring-amber-700/40',
        'danger' => 'bg-red-50 text-red-700 ring-red-200 dark:bg-red-900/30 dark:text-red-200 dark:ring-red-700/40',
        'info' => 'bg-blue-50 text-blue-700 ring-blue-200 dark:bg-blue-900/30 dark:text-blue-200 dark:ring-blue-700/40',
    ];
    $classes = $variants[$variant] ?? $variants['neutral'];
@endphp

<span {{ $attributes->class([$base, $classes]) }}>
    {{ $slot }}
</span>

