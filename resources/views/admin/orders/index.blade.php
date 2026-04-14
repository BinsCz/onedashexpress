<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Orders" subtitle="Review, filter, and manage marketplace orders" />
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-flash-messages />

        <x-ui.card padding="p-4">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-wrap gap-2">
                    @php
                        $tabs = [
                            '' => 'All',
                            'pending' => 'Pending',
                            'processing' => 'Processing',
                            'out_for_delivery' => 'Out for delivery',
                            'delivered' => 'Delivered',
                            'cancelled' => 'Cancelled',
                        ];
                    @endphp

                    @foreach ($tabs as $key => $label)
                        @php
                            $isActive = ($status ?? '') === $key;
                            $href = request()->fullUrlWithQuery(['status' => $key, 'page' => null]);
                        @endphp
                        <a href="{{ $href }}" class="{{ $isActive ? 'bg-gray-900 text-white dark:bg-gray-100 dark:text-gray-900' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700' }} inline-flex items-center rounded-xl px-3 py-2 text-sm font-semibold transition">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" class="flex w-full flex-col gap-2 sm:flex-row sm:items-center lg:w-auto">
                    <input name="q" value="{{ $q ?? '' }}" placeholder="Search order #, customer, shop…" class="w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900 dark:placeholder:text-gray-500" />
                    @if (($status ?? '') !== '')
                        <input type="hidden" name="status" value="{{ $status }}" />
                    @endif
                    <button class="rounded-xl bg-gray-900 px-4 py-2 text-sm font-bold text-white hover:bg-gray-800">Search</button>
                    @if (($q ?? '') !== '' || ($status ?? '') !== '')
                        <a href="{{ route('admin.orders.index') }}" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">Clear</a>
                    @endif
                </form>
            </div>
        </x-ui.card>

        <x-ui.card padding="p-0" class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-xs font-bold text-gray-600 dark:bg-gray-950 dark:text-gray-300">
                        <tr>
                            <th class="px-6 py-3 text-left">Order</th>
                            <th class="px-6 py-3 text-left">Customer</th>
                            <th class="px-6 py-3 text-left">Shop</th>
                            <th class="px-6 py-3 text-left">Placed</th>
                            <th class="px-6 py-3 text-left">Total</th>
                            <th class="px-6 py-3 text-left">Status</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($orders as $order)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $order->order_number }}</div>
                                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $order->customer->email ?? '' }}</div>
                                </td>
                                <td class="px-6 py-4 text-gray-700 dark:text-gray-200">
                                    <div class="font-semibold">{{ $order->customer->name ?? 'Customer' }}</div>
                                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $order->customer->email ?? '' }}</div>
                                </td>
                                <td class="px-6 py-4 text-gray-700 dark:text-gray-200">{{ $order->shop->name ?? '—' }}</td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $order->placed_at?->format('M d, Y H:i') ?? '—' }}</td>
                                <td class="px-6 py-4 font-bold text-market-orange">&#8369;{{ number_format((float) $order->total, 2) }}</td>
                                <td class="px-6 py-4">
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
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-sm font-bold text-gray-900 hover:text-market-orange dark:text-gray-100">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-0">
                                    <x-ui.empty-state title="No orders found" description="Try a different filter or search term." />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        <div>{{ $orders->links() }}</div>
    </div>
</x-app-layout>

