@php
    $success = session('success');
    $error = session('error');
@endphp

@if ($success)
    <div class="mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-900">
        {{ $success }}
    </div>
@endif

@if ($error)
    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
        {{ $error }}
    </div>
@endif

