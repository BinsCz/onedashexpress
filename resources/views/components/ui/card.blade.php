@props([
    'as' => 'div',
    'padding' => 'p-6',
])

<{{ $as }} {{ $attributes->class([
    'rounded-2xl border border-gray-100 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900',
    $padding,
]) }}>
    {{ $slot }}
</{{ $as }}>

