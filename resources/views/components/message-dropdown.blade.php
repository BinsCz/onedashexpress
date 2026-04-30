@php
    $deliveryChats = $deliveryChats ?? collect();
    $count = $deliveryChats->count();
@endphp

@if (auth()->check() && auth()->user()->isCustomer())
    <div x-data="{ open: false }" class="relative">
        <!-- Message Icon Button -->
        <button type="button"
                @click="open = !open"
                class="relative inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white p-2 text-gray-700 hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800 transition"
                aria-label="Messages">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 0 1-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
            @if ($count > 0)
                <span class="absolute -right-1 -top-1 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white">
                    {{ $count }}
                </span>
            @endif
        </button>

        <!-- Dropdown Panel -->
        <div x-cloak
             x-show="open"
             @click.outside="open = false"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="absolute right-0 z-50 mt-2 w-80 max-w-[calc(100vw-2rem)] origin-top-right overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-lg dark:border-gray-800 dark:bg-gray-900">

            <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-800">
                <div class="text-sm font-bold text-gray-900 dark:text-gray-100">Messages</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">
                    {{ $count > 0 ? $count . ' new from riders / sellers' : 'No new messages' }}
                </div>
            </div>

            <div class="max-h-80 overflow-y-auto">
                @forelse ($deliveryChats as $msg)
                    @php
                        $order = $msg->delivery?->order;
                        $senderName = $msg->sender?->name ?? 'User';
                        $isRider = $msg->sender?->isRider() ?? false;
                        $isSeller = $msg->sender?->isSeller() ?? false;
                        $roleLabel = $isRider ? 'Rider' : ($isSeller ? 'Seller' : 'User');
                    @endphp
                    <a href="{{ $order ? route('orders.show', $order) . '#deliveryTrackingRoot' : '#' }}"
                       class="flex items-start gap-3 px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-800 transition {{ $loop->first ? '' : 'border-t border-gray-100 dark:border-gray-800' }}">
                        <div class="shrink-0 grid h-9 w-9 place-items-center rounded-full bg-gray-900 text-white text-xs font-bold">
                            {{ strtoupper(substr($senderName, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="truncate text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $senderName }}</span>
                                <span class="shrink-0 text-[10px] text-gray-400 dark:text-gray-500">{{ $msg->created_at?->diffForHumans() ?? '' }}</span>
                            </div>
                            <div class="text-[11px] text-market-orange font-semibold">{{ $roleLabel }}</div>
                            <div class="mt-0.5 truncate text-xs text-gray-600 dark:text-gray-300">{{ $msg->body }}</div>
                            @if ($order)
                                <div class="mt-1 text-[11px] text-gray-400 dark:text-gray-500">Order {{ $order->order_number }}</div>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                        No messages yet.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endif

