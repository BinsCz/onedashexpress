<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header
            title="Dashboard"
            :subtitle="$shop?->name ?? 'No shop yet'"
        >
            <x-slot name="actions">
                <a href="{{ route('seller.shop.edit') }}" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                    Shop settings
                </a>
                <a href="{{ route('seller.products.create') }}" class="rounded-xl bg-market-orange px-4 py-2 text-sm font-bold text-white hover:bg-market-orange/90">
                    Add product
                </a>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-flash-messages />

        @if (! $shop)
            <x-ui.card class="border-orange-200 bg-orange-50 dark:border-orange-300/20 dark:bg-orange-900/10">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <div class="text-sm font-semibold text-market-orange">Shop not found</div>
                        <div class="mt-1 text-sm text-gray-700 dark:text-gray-200">Your account is a seller, but no shop profile exists yet.</div>
                    </div>
                    <a href="{{ route('seller.shop.edit') }}" class="inline-flex rounded-xl bg-gray-900 px-4 py-2 text-sm font-bold text-white hover:bg-gray-800">
                        Create / update shop
                    </a>
                </div>
            </x-ui.card>
        @endif

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-ui.card padding="p-5">
                <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">Total Orders</div>
                <div class="mt-2 text-2xl font-semibold">{{ $stats['orders'] }}</div>
            </x-ui.card>
            <x-ui.card padding="p-5">
                <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">Revenue</div>
                <div class="mt-2 text-2xl font-semibold text-market-orange">&#8369;{{ number_format((float) $stats['revenue'], 2) }}</div>
            </x-ui.card>
            <x-ui.card padding="p-5">
                <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">Pending</div>
                <div class="mt-2 text-2xl font-semibold">{{ $stats['pending'] }}</div>
            </x-ui.card>
            <x-ui.card padding="p-5">
                <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">Delivered</div>
                <div class="mt-2 text-2xl font-semibold">{{ $stats['delivered'] }}</div>
            </x-ui.card>
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            <x-ui.card class="lg:col-span-8">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <div class="text-sm font-semibold">Orders &amp; revenue</div>
                        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Last 14 days</div>
                    </div>
                    <a href="{{ route('seller.orders.index') }}" class="text-sm font-bold text-market-orange hover:underline">View orders</a>
                </div>
                <div class="mt-4">
                    <canvas id="sellerChart" height="120"></canvas>
                </div>
            </x-ui.card>

            <x-ui.card class="lg:col-span-4" padding="p-0">
                <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-800">
                    <div class="text-sm font-semibold">Top products</div>
                </div>
                <div class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($topProducts as $row)
                        <div class="flex items-center justify-between gap-3 px-6 py-4">
                            <div class="min-w-0">
                                <div class="truncate text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $row->product_name }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">Units sold</div>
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
            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 dark:border-gray-800">
                <div class="text-sm font-semibold">Recent orders</div>
                <a href="{{ route('seller.orders.index') }}" class="text-sm font-bold text-market-orange hover:underline">View all</a>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse ($recentOrders as $order)
                    <a href="{{ route('seller.orders.show', $order) }}" class="block px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-800/40">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <div class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $order->order_number }}</div>
                                <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    {{ $order->customer->email ?? '' }}
                                    @if ($order->placed_at)
                                        &middot; {{ $order->placed_at->format('M d, Y H:i') }}
                                    @endif
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-semibold text-market-orange">&#8369;{{ number_format((float) $order->total, 2) }}</div>
                                @php
                                    $variant = match ((string) $order->status->value) {
                                        'pending' => 'warning',
                                        'processing' => 'info',
                                        'out_for_delivery' => 'info',
                                        'delivered' => 'success',
                                        'cancelled' => 'danger',
                                        default => 'neutral',
                                    };
                                @endphp
                                <div class="mt-2">
                                    <x-ui.badge :variant="$variant">{{ str_replace('_', ' ', (string) $order->status->value) }}</x-ui.badge>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-10 text-center text-sm text-gray-600 dark:text-gray-300">No orders yet.</div>
                @endforelse
            </div>
        </x-ui.card>
    </div>

    @php
        $labels = ($daily ?? collect())->pluck('day')->map(fn ($d) => \Illuminate\Support\Carbon::parse($d)->format('M d'))->values();
        $orders = ($daily ?? collect())->pluck('orders')->map(fn ($v) => (int) $v)->values();
        $revenue = ($daily ?? collect())->pluck('revenue')->map(fn ($v) => (float) $v)->values();
    @endphp

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const ctx = document.getElementById('sellerChart');
        new Chart(ctx, {
            data: {
                labels: @json($labels),
                datasets: [
                    { type: 'bar', label: 'Orders', data: @json($orders), backgroundColor: 'rgba(255, 106, 0, 0.35)', borderColor: 'rgba(255, 106, 0, 1)', borderWidth: 1, yAxisID: 'y' },
                    { type: 'line', label: 'Revenue', data: @json($revenue), borderColor: 'rgba(17, 24, 39, 1)', backgroundColor: 'rgba(17, 24, 39, 0.1)', tension: 0.35, yAxisID: 'y1' },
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

