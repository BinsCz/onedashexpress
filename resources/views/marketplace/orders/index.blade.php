<x-market-layout>
    <div class="flex items-center justify-between">
        <h1 class="text-lg font-black">My Orders</h1>
        <a href="{{ route('products.index') }}" class="text-sm font-semibold text-market-orange hover:underline">Shop more</a>
    </div>

    <div class="mt-6 overflow-hidden rounded-3xl bg-white shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
        <div class="divide-y divide-gray-100 dark:divide-gray-800">
            @forelse ($orders as $order)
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
            @empty
                <div class="p-10 text-center text-sm text-gray-600 dark:text-gray-300">No orders yet.</div>
            @endforelse
        </div>
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
</x-market-layout>
