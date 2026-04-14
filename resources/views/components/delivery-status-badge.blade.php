@props(['status'])

@php
    $value = $status instanceof \App\Enums\DeliveryStatus ? $status->value : (string) $status;

    [$classes, $label] = match ($value) {
        'preparing' => ['bg-amber-50 text-amber-700 ring-amber-200', 'Preparing'],
        'picked_up' => ['bg-blue-50 text-blue-700 ring-blue-200', 'Picked up'],
        'out_for_delivery' => ['bg-purple-50 text-purple-700 ring-purple-200', 'Out for delivery'],
        'delivered' => ['bg-emerald-50 text-emerald-700 ring-emerald-200', 'Delivered'],
        default => ['bg-gray-100 text-gray-700 ring-gray-200', str_replace('_', ' ', $value)],
    };
@endphp

<span {{ $attributes->class(["inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset", $classes]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70"></span>
    <span class="whitespace-nowrap">{{ $label }}</span>
</span>

