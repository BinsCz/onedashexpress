<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Deliveries" subtitle="Search and manage your assigned deliveries" />
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-flash-messages />

        <x-ui.card padding="p-4">
            <form method="GET" action="{{ route('rider.deliveries.index') }}" class="grid gap-2 sm:grid-cols-3">
                <div>
                    <input name="q" value="{{ $q }}" placeholder="Search tracking, order, shop…" class="w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900 dark:placeholder:text-gray-500" />
                </div>
                <div>
                    <select name="status" class="w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900">
                        <option value="">All statuses</option>
                        @foreach ($statusOptions as $opt)
                            <option value="{{ $opt }}" @selected($status === $opt)>{{ str_replace('_', ' ', $opt) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <button class="w-full rounded-xl bg-gray-900 px-4 py-2 text-sm font-bold text-white hover:bg-gray-800">Filter</button>
                    @if ($q !== '' || $status !== '')
                        <a href="{{ route('rider.deliveries.index') }}" class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-center text-sm font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">Clear</a>
                    @endif
                </div>
            </form>
        </x-ui.card>

        <x-ui.card padding="p-0" class="overflow-hidden">
            <div class="hidden sm:grid grid-cols-12 gap-4 border-b border-gray-100 bg-gray-50 px-6 py-3 text-xs font-bold uppercase tracking-wider text-gray-500 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-300">
                <div class="col-span-4">Delivery</div>
                <div class="col-span-4">Shop / Customer</div>
                <div class="col-span-2">Status</div>
                <div class="col-span-2 text-right">Updated</div>
            </div>

            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse ($deliveries as $delivery)
                    <a href="{{ route('rider.deliveries.show', $delivery) }}" class="block px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-800/40">
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-12 sm:items-center sm:gap-4">
                            <div class="sm:col-span-4 min-w-0">
                                <div class="truncate text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $delivery->tracking_number ?? ('DEL-'.$delivery->id) }}</div>
                                <div class="truncate text-xs text-gray-500 dark:text-gray-400">{{ $delivery->order->order_number ?? '' }}</div>
                            </div>
                            <div class="sm:col-span-4 min-w-0">
                                <div class="truncate text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $delivery->order->shop->name ?? '—' }}</div>
                                <div class="truncate text-xs text-gray-500 dark:text-gray-400">
                                    {{ $delivery->order->shipping_address['city'] ?? '' }}
                                    @if (! empty($delivery->order->shipping_address['name']))
                                        &middot; {{ $delivery->order->shipping_address['name'] }}
                                    @endif
                                </div>
                            </div>
                            <div class="sm:col-span-2">
                                <x-delivery-status-badge :status="$delivery->status" />
                            </div>
                            <div class="sm:col-span-2 text-xs text-gray-500 dark:text-gray-400 sm:text-right">
                                {{ $delivery->updated_at?->format('M d, Y H:i') }}
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-12 text-center text-sm text-gray-600 dark:text-gray-300">No deliveries found.</div>
                @endforelse
            </div>
        </x-ui.card>

        <div>{{ $deliveries->links() }}</div>
    </div>
</x-app-layout>

