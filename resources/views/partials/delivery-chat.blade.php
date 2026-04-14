@php
    /** @var \App\Models\Delivery $delivery */
    $messages = $delivery->messages ?? collect();
    $meId = auth()->id();
@endphp

<div class="flex items-start justify-between gap-3">
    <div>
        <div class="text-sm font-semibold">{{ $title ?? 'Chat' }}</div>
        @if (! empty($subtitle))
            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $subtitle }}</div>
        @endif
    </div>

    @if (! empty($counterpartPhone))
        <a href="tel:{{ $counterpartPhone }}" class="shrink-0 inline-flex rounded-xl bg-gray-900 px-3 py-2 text-xs font-bold text-white hover:bg-gray-800">Call</a>
    @endif
</div>

<div class="mt-4 max-h-80 space-y-2 overflow-auto rounded-2xl border border-gray-100 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-950">
    @forelse ($messages as $message)
        @php
            $isMine = (int) $message->sender_id === (int) $meId;
        @endphp
        <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }}">
            <div class="{{ $isMine ? 'bg-gray-900 text-white' : 'bg-white text-gray-900 dark:bg-gray-900 dark:text-gray-100' }} max-w-[85%] rounded-2xl px-4 py-3 shadow-sm">
                <div class="{{ $isMine ? 'text-gray-200' : 'text-gray-500 dark:text-gray-400' }} text-[11px] font-semibold">
                    {{ $message->sender?->name ?? 'User' }} &middot; {{ $message->created_at?->format('M d, H:i') ?? '' }}
                </div>
                <div class="mt-1 whitespace-pre-line text-sm leading-relaxed">
                    {{ $message->body }}
                </div>
            </div>
        </div>
    @empty
        <div class="rounded-2xl border border-gray-100 bg-white px-4 py-3 text-sm text-gray-700 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200">
            No messages yet.
        </div>
    @endforelse
</div>

<form method="POST" action="{{ $postUrl }}" class="mt-4 space-y-3">
    @csrf
    <textarea name="body" rows="3" class="w-full resize-none rounded-2xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900" placeholder="Type a message…">{{ old('body') }}</textarea>
    <x-input-error :messages="$errors->get('body')" class="mt-1" />
    <button class="w-full rounded-xl bg-market-orange px-4 py-3 text-sm font-bold text-white hover:bg-market-orange/90">Send message</button>
</form>

@if (! empty($quickMessages) && is_array($quickMessages))
    <form method="POST" action="{{ $postUrl }}" class="mt-3 flex flex-wrap gap-2">
        @csrf
        @foreach ($quickMessages as $quick)
            <button type="submit" name="body" value="{{ $quick }}" class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                {{ $quick }}
            </button>
        @endforeach
    </form>
@endif

