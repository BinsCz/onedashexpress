<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header 
            title="Deliveries" 
            subtitle="Search and manage your assigned deliveries"
        />
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        <x-flash-messages />

        <!-- FILTER CARD -->
        <x-ui.card class="border border-gray-100 shadow-sm dark:border-gray-800">
            <form method="GET" action="{{ route('rider.deliveries.index') }}" class="grid gap-3 sm:grid-cols-12">

                <div class="sm:col-span-5">
                    <input name="q" value="{{ $q }}"
                        placeholder="Search tracking, order, shop…"
                        class="w-full rounded-xl border-gray-200 bg-white text-sm shadow-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900" />
                </div>

                <div class="sm:col-span-4">
                    <select name="status"
                        class="w-full rounded-xl border-gray-200 bg-white text-sm shadow-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900">
                        <option value="">All statuses</option>
                        @foreach ($statusOptions as $opt)
                            <option value="{{ $opt }}" @selected($status === $opt)>
                                {{ str_replace('_', ' ', $opt) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-3 flex gap-2">
                    <button
                        class="flex-1 rounded-xl bg-gray-900 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-gray-800">
                        Filter
                    </button>

                    @if ($q !== '' || $status !== '')
                        <a href="{{ route('rider.deliveries.index') }}"
                            class="flex-1 rounded-xl border border-gray-200 bg-white px-4 py-2 text-center text-sm font-bold text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                            Clear
                        </a>
                    @endif
                </div>
            </form>
        </x-ui.card>

        <!-- LIST CARD -->
        <x-ui.card class="overflow-hidden border border-gray-100 shadow-sm dark:border-gray-800">

            <!-- HEADER ROW -->
            <div class="hidden sm:grid grid-cols-12 gap-4 border-b border-gray-100 bg-gray-50 px-6 py-3 text-xs font-bold uppercase tracking-wider text-gray-500 dark:border-gray-800 dark:bg-gray-950">
                <div class="col-span-4">Delivery</div>
                <div class="col-span-4">Shop / Customer</div>
                <div class="col-span-2">Status</div>
                <div class="col-span-2 text-right">Updated</div>
            </div>

            <!-- ITEMS -->
            <div class="divide-y divide-gray-100 dark:divide-gray-800">

                @forelse ($deliveries as $delivery)
                    <a href="{{ route('rider.deliveries.show', $delivery) }}"
                       class="group block px-6 py-4 transition hover:bg-gray-50 dark:hover:bg-gray-900/40">

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-12 sm:items-center sm:gap-4">

                            <!-- DELIVERY -->
                            <div class="sm:col-span-4 min-w-0">
                                <div class="truncate text-sm font-bold text-gray-900 dark:text-gray-100 group-hover:text-market-orange transition">
                                    {{ $delivery->tracking_number ?? ('DEL-'.$delivery->id) }}
                                </div>
                                <div class="truncate text-xs text-gray-500 dark:text-gray-400">
                                    {{ $delivery->order->order_number ?? '' }}
                                </div>
                            </div>

                            <!-- SHOP / CUSTOMER -->
                            <div class="sm:col-span-4 min-w-0">
                                <div class="truncate text-sm font-semibold text-gray-900 dark:text-gray-100">
                                    {{ $delivery->order->shop->name ?? '—' }}
                                </div>
                                <div class="truncate text-xs text-gray-500 dark:text-gray-400">
                                    {{ $delivery->order->shipping_address['city'] ?? '' }}
                                    @if (!empty($delivery->order->shipping_address['name']))
                                        · {{ $delivery->order->shipping_address['name'] }}
                                    @endif
                                </div>
                            </div>

                            <!-- STATUS -->
                            <div class="sm:col-span-2">
                                <div class="inline-flex">
                                    <x-delivery-status-badge :status="$delivery->status" />
                                </div>
                            </div>

                            <!-- UPDATED -->
                            <div class="sm:col-span-2 text-xs text-gray-500 dark:text-gray-400 sm:text-right">
                                {{ $delivery->updated_at?->format('M d, Y H:i') }}
                            </div>

                        </div>
                    </a>
                @empty
                    <div class="px-6 py-14 text-center">
                        <div class="text-sm font-semibold text-gray-700 dark:text-gray-200">
                            No deliveries found
                        </div>
                        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Try adjusting your filters
                        </div>
                    </div>
                @endforelse

            </div>
        </x-ui.card>

        <!-- PAGINATION -->
        <div class="flex justify-center">
            <div class="rounded-xl bg-white px-4 py-2 shadow-sm dark:bg-gray-900">
                {{ $deliveries->links() }}
            </div>
        </div>

    </div>
</x-app-layout>