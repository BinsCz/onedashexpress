<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header 
            title="Dashboard" 
            :subtitle="'Welcome back, '.auth()->user()->name.'.'"
        >
            <x-slot name="actions">
                <a href="{{ route('rider.map') }}"
                   class="rounded-xl bg-market-orange px-4 py-2 text-sm font-bold text-white shadow-sm hover:shadow-md hover:bg-market-orange/90 transition">
                    Live map
                </a>

                <a href="{{ route('rider.deliveries.index') }}"
                   class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                    View deliveries
                </a>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        <x-flash-messages />

        <!-- STATS GRID -->
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">

            @foreach ([
                ['label' => 'Active', 'value' => $stats['active'] ?? 0],
                ['label' => 'Preparing', 'value' => $stats['preparing'] ?? 0],
                ['label' => 'Out for delivery', 'value' => $stats['out_for_delivery'] ?? 0],
                ['label' => 'Delivered today', 'value' => $stats['delivered_today'] ?? 0],
            ] as $stat)

                <x-ui.card class="group border border-gray-100 shadow-sm hover:shadow-md transition dark:border-gray-800">
                    <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                        {{ $stat['label'] }}
                    </div>
                    <div class="mt-2 text-3xl font-extrabold text-gray-900 dark:text-gray-100 group-hover:text-market-orange transition">
                        {{ (int) $stat['value'] }}
                    </div>
                </x-ui.card>

            @endforeach

            <!-- OFFER CARD (FEATURED) -->
            <x-ui.card class="sm:col-span-2 lg:col-span-4 border border-gray-100 shadow-md dark:border-gray-800">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div>
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                            Available offers
                        </div>

                        <div class="mt-2 text-3xl font-extrabold text-gray-900 dark:text-gray-100">
                            {{ (int) ($stats['offers'] ?? 0) }}
                        </div>

                        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            New orders you can accept from the live map.
                        </div>
                    </div>

                    <a href="{{ route('rider.map') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                        Open live map
                    </a>

                </div>

            </x-ui.card>

        </div>

        <!-- MAIN GRID -->
        <div class="grid gap-6 lg:grid-cols-12">

            <!-- ACTIVE DELIVERIES -->
            <x-ui.card class="lg:col-span-7 border border-gray-100 shadow-sm dark:border-gray-800" padding="p-0">

                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 dark:border-gray-800">
                    <h2 class="text-sm font-bold">Active deliveries</h2>
                    <a href="{{ route('rider.deliveries.index') }}"
                       class="text-sm font-bold text-market-orange hover:underline">
                        View all
                    </a>
                </div>

                <div class="divide-y divide-gray-100 dark:divide-gray-800">

                    @forelse ($activeDeliveries as $delivery)
                        <a href="{{ route('rider.deliveries.show', $delivery) }}"
                           class="group block px-6 py-4 transition hover:bg-gray-50 dark:hover:bg-gray-900/40">

                            <div class="flex items-center justify-between gap-4">

                                <div class="min-w-0">
                                    <div class="text-sm font-bold text-gray-900 dark:text-gray-100 group-hover:text-market-orange transition truncate">
                                        {{ $delivery->tracking_number ?? ('DEL-'.$delivery->id) }}
                                    </div>

                                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400 truncate">
                                        {{ $delivery->order->shop->name ?? '—' }} · {{ $delivery->order->order_number ?? '' }}
                                    </div>
                                </div>

                                <div class="text-right shrink-0">
                                    <x-delivery-status-badge :status="$delivery->status" />
                                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                        {{ $delivery->updated_at?->diffForHumans() }}
                                    </div>
                                </div>

                            </div>
                        </a>
                    @empty
                        <div class="px-6 py-10 text-center text-sm text-gray-600 dark:text-gray-300">
                            No active deliveries right now.
                        </div>
                    @endforelse

                </div>

            </x-ui.card>

            <!-- RECENT -->
            <x-ui.card class="lg:col-span-5 border border-gray-100 shadow-sm dark:border-gray-800" padding="p-0">

                <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-800">
                    <h2 class="text-sm font-bold">Recent deliveries</h2>
                </div>

                <div class="divide-y divide-gray-100 dark:divide-gray-800">

                    @forelse ($recentDeliveries as $delivery)
                        <a href="{{ route('rider.deliveries.show', $delivery) }}"
                           class="block px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-900/40 transition">

                            <div class="flex items-center justify-between gap-3">

                                <div class="min-w-0">
                                    <div class="text-sm font-semibold text-gray-900 dark:text-gray-100 truncate">
                                        {{ $delivery->tracking_number ?? ('DEL-'.$delivery->id) }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400 truncate">
                                        {{ $delivery->order->shop->name ?? '—' }}
                                    </div>
                                </div>

                                <div class="shrink-0">
                                    <x-delivery-status-badge :status="$delivery->status" />
                                </div>

                            </div>

                        </a>
                    @empty
                        <div class="px-6 py-10 text-center text-sm text-gray-600 dark:text-gray-300">
                            No deliveries yet.
                        </div>
                    @endforelse

                </div>

            </x-ui.card>

        </div>
    </div>
</x-app-layout>