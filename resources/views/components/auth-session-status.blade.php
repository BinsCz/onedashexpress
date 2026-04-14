@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-900']) }}>
        {{ $status }}
    </div>
@endif
