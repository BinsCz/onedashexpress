@props([
    'title',
    'subtitle' => null,
])

<div {{ $attributes->class('flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between') }}>
    <div class="min-w-0">
        <h2 class="truncate text-xl font-semibold tracking-tight text-gray-900 dark:text-gray-100">{{ $title }}</h2>
        @if ($subtitle)
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">{{ $subtitle }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="flex shrink-0 flex-wrap gap-2">
            {{ $actions }}
        </div>
    @endisset
</div>

