@props([
    'as' => 'div',
    'padding' => 'p-6',
])

<{{ $as }} {{ $attributes->class([
    'rounded-2xl border border-orange-100 bg-white shadow-sm hover:shadow-md hover:border-orange-200 transition-all duration-200 dark:border-gray-800 dark:bg-gray-900 dark:hover:border-orange-900/30',
    $padding,
]) }}>
    {{ $slot }}
</{{ $as }}>
