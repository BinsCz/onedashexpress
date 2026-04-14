@props([
    'title',
    'description' => null,
])

<div {{ $attributes->class('rounded-2xl border border-dashed border-gray-200 bg-white p-8 text-center dark:border-gray-800 dark:bg-gray-900') }}>
    <div class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-gray-50 text-gray-700 ring-1 ring-gray-100 dark:bg-gray-800 dark:text-gray-200 dark:ring-gray-700">
        @isset($icon)
            {!! $icon !!}
        @else
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-9-9 9 9 0 0 1 9 9Z" />
            </svg>
        @endisset
    </div>

    <div class="mt-4 text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $title }}</div>
    @if ($description)
        <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">{{ $description }}</div>
    @endif

    @isset($actions)
        <div class="mt-5 flex flex-wrap justify-center gap-2">
            {{ $actions }}
        </div>
    @endisset
</div>

