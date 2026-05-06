<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Admin dashboard" subtitle="System overview">
            <x-slot name="actions">
                <a href="{{ route('admin.users.index') }}" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">Users</a>
                <a href="{{ route('admin.shops.index') }}" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">Shops</a>
                <a href="{{ route('admin.products.index') }}" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">Products</a>
                <a href="{{ route('admin.rider-applications.index') }}" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">Riders</a>
                <a href="{{ route('admin.orders.index') }}" class="rounded-xl bg-gray-900 px-4 py-2 text-sm font-bold text-white hover:bg-gray-800 dark:bg-gray-100 dark:text-gray-900">Orders</a>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-flash-messages />

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-ui.card padding="p-5">
                <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">Total users</div>
                <div class="mt-2 flex items-end justify-between gap-3">
                    <div class="text-2xl font-semibold">{{ $totals['users'] }}</div>
                    <x-ui.badge variant="warning">Active</x-ui.badge>
                </div>
            </x-ui.card>
            <x-ui.card padding="p-5">
                <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">Total sellers</div>
                <div class="mt-2 flex items-end justify-between gap-3">
                    <div class="text-2xl font-semibold">{{ $totals['sellers'] }}</div>
                    <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">Shops: {{ $totals['shops'] }}</div>
                </div>
            </x-ui.card>
            <x-ui.card padding="p-5">
                <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">Total orders</div>
                <div class="mt-2 flex items-end justify-between gap-3">
                    <div class="text-2xl font-semibold">{{ $totals['orders'] }}</div>
                    <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">Products: {{ $totals['products'] }}</div>
                </div>
            </x-ui.card>
            <x-ui.card padding="p-5">
                <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">Total revenue</div>
                <div class="mt-2 text-2xl font-semibold text-market-orange">&#8369;{{ number_format((float) $totals['revenue'], 2) }}</div>
            </x-ui.card>
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            <x-ui.card class="lg:col-span-8">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <div class="text-sm font-semibold">Orders &amp; revenue</div>
                        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Last 14 days</div>
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">Chart.js</div>
                </div>
                <div class="mt-4">
                    <canvas id="ordersChart" height="120"></canvas>
                </div>
            </x-ui.card>

            <x-ui.card class="lg:col-span-4" padding="p-0">
                <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-800">
                    <div class="text-sm font-semibold">Best selling</div>
                </div>
                <div class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($bestSelling as $row)
                        <div class="flex items-center justify-between gap-3 px-6 py-4">
                            <div class="min-w-0">
                                <div class="truncate text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $row->product_name }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">Product ID: {{ $row->product_id }}</div>
                            </div>
                            <div class="text-sm font-semibold">{{ (int) $row->qty }}</div>
                        </div>
                    @empty
                        <div class="px-6 py-10 text-center text-sm text-gray-600 dark:text-gray-300">No data yet.</div>
                    @endforelse
                </div>
            </x-ui.card>
        </div>

        <x-ui.card padding="p-0" class="overflow-hidden">
            <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-800">
                <div class="text-sm font-semibold">Recent orders</div>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse ($recentOrders as $order)
                    <a href="{{ route('admin.orders.show', $order) }}" class="block px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-800/40">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <div class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $order->order_number }}</div>
                                <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $order->customer->email ?? '' }} &middot; {{ $order->shop->name ?? '' }}</div>
                            </div>
                            <div class="text-sm font-semibold text-market-orange">&#8369;{{ number_format((float) $order->total, 2) }}</div>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-10 text-center text-sm text-gray-600 dark:text-gray-300">No orders yet.</div>
                @endforelse
            </div>
        </x-ui.card>
    </div>

    @php
        $labels = $daily->pluck('day')->map(fn ($d) => \Illuminate\Support\Carbon::parse($d)->format('M d'))->values();
        $orders = $daily->pluck('orders')->map(fn ($v) => (int) $v)->values();
        $revenue = $daily->pluck('revenue')->map(fn ($v) => (float) $v)->values();
    @endphp

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const ctx = document.getElementById('ordersChart');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($labels),
                datasets: [
                    { label: 'Orders', data: @json($orders), backgroundColor: 'rgba(255, 106, 0, 0.35)', borderColor: 'rgba(255, 106, 0, 1)', borderWidth: 1, yAxisID: 'y' },
                    { label: 'Revenue', data: @json($revenue), type: 'line', borderColor: 'rgba(17, 24, 39, 1)', backgroundColor: 'rgba(17, 24, 39, 0.1)', tension: 0.35, yAxisID: 'y1' },
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                    y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false } },
                }
            }
        });
    </script>
</x-app-layout>

