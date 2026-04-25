<x-market-layout>
    <div class="flex items-center justify-between">
        <h1 class="text-lg font-black">My Orders</h1>
        <a href="{{ route('products.index') }}" class="text-sm font-semibold text-market-orange hover:underline">Shop more</a>
    </div>

    <div class="mt-6 overflow-hidden rounded-3xl bg-white shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
        <div class="divide-y divide-gray-100 dark:divide-gray-800">
            @forelse ($orders as $order)
                <div class="relative group">
                    <a href="{{ route('orders.show', $order) }}" class="block p-5 hover:bg-gray-50 dark:hover:bg-gray-800">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <div class="text-sm font-black">{{ $order->order_number }}</div>
                                <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $order->shop->name }} · {{ $order->placed_at?->format('M d, Y H:i') }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-black text-market-orange">&#8369;{{ number_format((float) $order->total, 2) }}</div>
                                <div class="mt-1 inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700 dark:bg-gray-800 dark:text-gray-200">
                                    {{ str_replace('_', ' ', (string) $order->status->value) }}
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 text-xs text-gray-600 dark:text-gray-400">
                            {{ $order->items->count() }} item(s)
                            @if ($order->delivery)
                                · Delivery: {{ str_replace('_', ' ', (string) $order->delivery->status->value) }}
                            @endif
                        </div>
                    </a>
                    @if ($order->delivery && $order->delivery->status->value === 'out_for_delivery')
                        <div class="absolute top-4 right-4 z-10 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('orders.show', $order) }}#deliveryTrackingRoot" class="inline-flex items-center gap-1 rounded-full bg-market-orange/90 backdrop-blur-sm px-3 py-1.5 text-xs font-bold text-white shadow-lg hover:bg-market-orange">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m0 0a9 9 0 019-9m-9 9a9 9 0 019 9M3 3h18M5 12h14" />
                                </svg>
                                Live Track
                            </a>
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-10 text-center text-sm text-gray-600 dark:text-gray-300">No orders yet.</div>
            @endforelse
        </div>
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
</x-market-layout>
