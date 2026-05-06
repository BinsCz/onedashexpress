<x-seller-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-black">Analytics</h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Sales performance and insights</p>
    </div>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-3xl bg-white p-6 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
            <div class="text-sm font-semibold text-gray-600 dark:text-gray-400">Total Sales</div>
            <div class="mt-2 text-3xl font-black text-market-orange">&#8369;{{ number_format($stats['total_sales'], 2) }}</div>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
            <div class="text-sm font-semibold text-gray-600 dark:text-gray-400">Total Orders</div>
            <div class="mt-2 text-3xl font-black">{{ $stats['total_orders'] }}</div>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
            <div class="text-sm font-semibold text-gray-600 dark:text-gray-400">Pending Orders</div>
            <div class="mt-2 text-3xl font-black text-yellow-500">{{ $stats['pending_orders'] }}</div>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
            <div class="text-sm font-semibold text-gray-600 dark:text-gray-400">Low Stock Items</div>
            <div class="mt-2 text-3xl font-black text-red-500">{{ $stats['low_stock_products'] }}</div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-3xl bg-white p-6 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-lg font-bold">Sales (Last 30 Days)</h2>
            <div class="mt-4">
                @if($salesByDay->isEmpty())
                    <p class="text-sm text-gray-600 dark:text-gray-400">No sales data yet</p>
                @else
                    <div class="space-y-2">
                        @foreach($salesByDay as $day)
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600 dark:text-gray-400">{{ \Carbon\Carbon::parse($day->date)->format('M d') }}</span>
                                <span class="font-bold">&#8369;{{ number_format($day->total, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-lg font-bold">Top Products</h2>
            <div class="mt-4">
                @if($topProducts->isEmpty())
                    <p class="text-sm text-gray-600 dark:text-gray-400">No products sold yet</p>
                @else
                    <div class="space-y-3">
                        @foreach($topProducts as $product)
                            <div class="flex items-center justify-between">
                                <div class="flex min-w-0 items-center gap-3">
                                    <div class="h-10 w-10 overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-800">
                                        @if($product->thumbnail_path)
                                            <img src="{{ asset('storage/'.$product->thumbnail_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <div class="truncate text-sm font-semibold">{{ $product->name }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $product->total_sold ?? 0 }} sold</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-seller-layout>
