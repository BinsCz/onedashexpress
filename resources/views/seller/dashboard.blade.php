<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header
            title="Dashboard"
            :subtitle="$shop?->name ?? 'No shop yet'"
        >
            <x-slot name="actions">
                <a href="{{ route('seller.products.create') }}" class="rounded-xl bg-market-orange px-4 py-2 text-sm font-bold text-white hover:bg-market-orange/90 shadow-sm">
                    <span class="flex items-center gap-2">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                        </svg>
                        Add product
                    </span>
                </a>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-flash-messages />

        @if (! $shop)
            <x-ui.card class="border-orange-200 bg-orange-50 dark:border-orange-300/20 dark:bg-orange-900/10">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-start gap-3">
                        <div class="rounded-xl bg-market-orange/10 p-3">
                            <svg class="h-6 w-6 text-market-orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-market-orange">Shop not found</div>
                            <div class="mt-1 text-sm text-gray-700 dark:text-gray-200">Your account is a seller, but no shop profile exists yet. Create one to start selling!</div>
                        </div>
                    </div>
                    <a href="{{ route('seller.shop.edit') }}" class="inline-flex items-center gap-2 rounded-xl bg-market-orange px-4 py-2.5 text-sm font-bold text-white hover:bg-market-orange/90 shadow-sm whitespace-nowrap">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                        </svg>
                        Create shop
                    </a>
                </div>
            </x-ui.card>
        @endif

        <!-- Stats Grid -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-ui.card padding="p-6" class="hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Total Orders</div>
                        <div class="mt-2 text-3xl font-black text-gray-900 dark:text-gray-100">{{ $stats['orders'] }}</div>
                    </div>
                    <div class="rounded-2xl bg-blue-50 p-3 dark:bg-blue-900/20">
                        <svg class="h-8 w-8 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card padding="p-6" class="hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Revenue</div>
                        <div class="mt-2 text-3xl font-black text-market-orange">₱{{ number_format((float) $stats['revenue'], 0) }}</div>
                    </div>
                    <div class="rounded-2xl bg-orange-50 p-3 dark:bg-orange-900/20">
                        <svg class="h-8 w-8 text-market-orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card padding="p-6" class="hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Pending</div>
                        <div class="mt-2 text-3xl font-black text-yellow-600 dark:text-yellow-400">{{ $stats['pending'] }}</div>
                    </div>
                    <div class="rounded-2xl bg-yellow-50 p-3 dark:bg-yellow-900/20">
                        <svg class="h-8 w-8 text-yellow-600 dark:text-yellow-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card padding="p-6" class="hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Delivered</div>
                        <div class="mt-2 text-3xl font-black text-green-600 dark:text-green-400">{{ $stats['delivered'] }}</div>
                    </div>
                    <div class="rounded-2xl bg-green-50 p-3 dark:bg-green-900/20">
                        <svg class="h-8 w-8 text-green-600 dark:text-green-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            <x-ui.card class="lg:col-span-8" padding="p-6">
                <div class="flex items-center justify-between gap-3 mb-6">
                    <div>
                        <div class="text-base font-bold text-gray-900 dark:text-gray-100">Orders & Revenue</div>
                        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Performance over the last 14 days</div>
                    </div>
                    <a href="{{ route('seller.orders.index') }}" class="inline-flex items-center gap-1 text-sm font-bold text-market-orange hover:underline">
                        View all
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
                <div class="mt-4">
                    <canvas id="sellerChart" height="100"></canvas>
                </div>
            </x-ui.card>

            <x-ui.card class="lg:col-span-4" padding="p-0">
                <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-800">
                    <div class="text-base font-bold text-gray-900 dark:text-gray-100">Top Products</div>
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Best sellers</div>
                </div>
                <div class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($topProducts as $row)
                        <div class="flex items-center justify-between gap-3 px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-800/40 transition">
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $row->product_name }}</div>
                                <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ (int) $row->qty }} units sold</div>
                            </div>
                            <div class="rounded-full bg-market-orange/10 px-3 py-1">
                                <div class="text-sm font-bold text-market-orange">{{ (int) $row->qty }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-12 text-center">
                            <div class="mx-auto w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center mb-3">
                                <svg class="h-8 w-8 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7H4l2-3h12l2 3Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7v13h16V7" />
                                </svg>
                            </div>
                            <div class="text-sm font-semibold text-gray-600 dark:text-gray-300">No sales yet</div>
                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Start selling to see your top products</div>
                        </div>
                    @endforelse
                </div>
            </x-ui.card>
        </div>

        <x-ui.card padding="p-0" class="overflow-hidden">
            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 dark:border-gray-800">
                <div>
                    <div class="text-base font-bold text-gray-900 dark:text-gray-100">Recent Orders</div>
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Latest customer orders</div>
                </div>
                <a href="{{ route('seller.orders.index') }}" class="inline-flex items-center gap-1 text-sm font-bold text-market-orange hover:underline">
                    View all
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse ($recentOrders as $order)
                    <a href="{{ route('seller.orders.show', $order) }}" class="block px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-800/40 transition">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="rounded-xl bg-gray-100 dark:bg-gray-800 p-3">
                                    <svg class="h-5 w-5 text-gray-600 dark:text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ $order->order_number }}</div>
                                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                        {{ $order->customer->name ?? $order->customer->email ?? 'Customer' }}
                                        @if ($order->placed_at)
                                            &middot; {{ $order->placed_at->diffForHumans() }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="text-right">
                                    <div class="text-sm font-bold text-market-orange">₱{{ number_format((float) $order->total, 2) }}</div>
                                    <div class="mt-1">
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
                                        <x-ui.badge :variant="$variant">{{ str_replace('_', ' ', (string) $order->status->value) }}</x-ui.badge>
                                    </div>
                                </div>
                                <svg class="h-5 w-5 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-12 text-center">
                        <div class="mx-auto w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center mb-3">
                            <svg class="h-8 w-8 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="text-sm font-semibold text-gray-600 dark:text-gray-300">No orders yet</div>
                        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Orders from customers will appear here</div>
                    </div>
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

