<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="$order->order_number" subtitle="Order details">
            <x-slot name="actions">
                <a href="{{ route('seller.orders.index') }}" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                    Back
                </a>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-flash-messages />

        <div class="grid gap-6 lg:grid-cols-12">
            <x-ui.card class="lg:col-span-8" padding="p-0">
                <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-800">
                    <div class="text-sm font-semibold">Items</div>
                </div>
                <div class="divide-y divide-gray-100 dark:divide-gray-800">
                    @foreach ($order->items as $item)
                        <div class="flex items-center justify-between gap-4 px-6 py-4">
                            <div class="flex min-w-0 items-center gap-3">
                                <div class="h-12 w-12 overflow-hidden rounded-xl bg-gray-100 ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                                    @if ($item->product?->thumbnail_path)
                                        <img src="{{ asset('storage/'.$item->product->thumbnail_path) }}" alt="{{ $item->product_name }}" class="h-full w-full object-cover" loading="lazy" />
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <div class="truncate text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $item->product_name }}</div>
                                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Qty {{ (int) $item->quantity }}</div>
                                </div>
                            </div>
                            <div class="text-sm font-semibold text-market-orange">&#8369;{{ number_format((float) $item->line_total, 2) }}</div>
                        </div>
                    @endforeach
                </div>
            </x-ui.card>

            <div class="lg:col-span-4 space-y-4">
                <x-ui.card>
                    <div class="text-sm font-semibold">Customer</div>
                    <div class="mt-2 text-sm text-gray-700 dark:text-gray-200">{{ $order->customer->name ?? '' }}</div>
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $order->customer->email ?? '' }}</div>
                </x-ui.card>

                @if($order->payment_method === 'gcash')
                <x-ui.card>
                    <div class="text-sm font-semibold mb-3">GCash Payment</div>
                    <div class="space-y-2 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Status</span>
                            @if($order->payment_status === 'completed')
                                <x-ui.badge variant="success">✓ Confirmed</x-ui.badge>
                            @elseif($order->payment_status === 'pending_verification')
                                <x-ui.badge variant="warning">⏳ Verify</x-ui.badge>
                            @else
                                <x-ui.badge variant="danger">⚠ Pending</x-ui.badge>
                            @endif
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Amount</span>
                            <span class="font-bold">₱{{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>
                    
                    @if($order->payment_proof_path)
                        <div class="mt-4">
                            <div class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2">Payment Proof</div>
                            <a href="{{ asset('storage/' . $order->payment_proof_path) }}" target="_blank" class="block">
                                <img src="{{ asset('storage/' . $order->payment_proof_path) }}" 
                                     alt="Payment Proof" 
                                     class="w-full rounded-xl border border-gray-200 dark:border-gray-700">
                            </a>
                        </div>
                    @endif

                    @if($order->payment_status === 'pending_verification')
                        <form class="mt-4" method="POST" action="{{ route('seller.orders.update', $order) }}">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="{{ $order->status->value }}">
                            <input type="hidden" name="payment_status" value="completed">
                            <button class="w-full rounded-xl bg-green-600 px-4 py-3 text-sm font-bold text-white hover:bg-green-700">
                                Confirm Payment Received
                            </button>
                        </form>
                    @endif
                </x-ui.card>
                @endif

                <x-ui.card>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-sm font-semibold">Status</div>
                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Update fulfillment state</div>
                        </div>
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

                    <form class="mt-4 space-y-3" method="POST" action="{{ route('seller.orders.update', $order) }}">
                        @csrf
                        @method('PUT')
                        <select name="status" class="w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900">
                            @foreach (['pending','processing','out_for_delivery','delivered','cancelled'] as $s)
                                <option value="{{ $s }}" @selected($order->status->value === $s)>{{ str_replace('_', ' ', $s) }}</option>
                            @endforeach
                        </select>
                        <button class="w-full rounded-xl bg-gray-900 px-4 py-3 text-sm font-bold text-white hover:bg-gray-800">Update status</button>
                    </form>
                </x-ui.card>

                <x-ui.card>
                    @if ($order->delivery)
                        @php
                            $rider = $order->delivery->rider;
                            $delivery = $order->delivery;
                            $locationUrl = $delivery->last_lat && $delivery->last_lng
                                ? ('https://www.google.com/maps/search/?api=1&query='.urlencode($delivery->last_lat.','.$delivery->last_lng))
                                : null;
                        @endphp

                        @include('partials.delivery-chat', [
                            'delivery' => $delivery,
                            'title' => 'Chat with rider',
                            'subtitle' => $rider ? ('Rider: '.$rider->name) : 'No rider assigned yet.',
                            'counterpartPhone' => $rider?->phone,
                            'postUrl' => route('seller.orders.delivery-messages.store', [$order, $delivery]),
                            'quickMessages' => [
                                'Please call me when you arrive for pickup.',
                                'Order is ready. You can pick up now.',
                                'Customer requested a change—please check notes.',
                            ],
                        ])

                        <div class="mt-6 border-t border-gray-100 pt-5 dark:border-gray-800">
                            <div class="text-sm font-semibold">ETA & location</div>
                            <div class="mt-3 space-y-2 text-sm">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="text-gray-700 dark:text-gray-200">ETA</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $delivery->estimated_delivery_at?->format('M d, H:i') ?? '—' }}</div>
                                </div>
                                @if ($delivery->eta_note)
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Note: {{ $delivery->eta_note }}</div>
                                @endif
                                <div class="flex items-center justify-between gap-3">
                                    <div class="text-gray-700 dark:text-gray-200">Last location</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $delivery->last_location_at?->format('M d, H:i') ?? '—' }}</div>
                                </div>
                                @if ($locationUrl)
                                    <a href="{{ $locationUrl }}" target="_blank" rel="noopener" class="inline-flex rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                                        View rider on map
                                    </a>
                                @endif
                            </div>
                        </div>

                        <div class="mt-6 border-t border-gray-100 pt-5 dark:border-gray-800">
                            <div class="text-sm font-semibold">Reported issues</div>
                            <div class="mt-3 space-y-2">
                                @forelse (($delivery->issues ?? collect())->sortByDesc('id')->take(3) as $issue)
                                    <div class="rounded-2xl border border-gray-100 bg-gray-50 px-4 py-3 dark:border-gray-800 dark:bg-gray-950">
                                        <div class="flex items-center justify-between gap-3">
                                            <div class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ str_replace('_', ' ', $issue->type) }}</div>
                                            <div class="text-[11px] text-gray-500 dark:text-gray-400">{{ $issue->created_at?->format('M d, H:i') }}</div>
                                        </div>
                                        <div class="mt-2 text-sm text-gray-800 dark:text-gray-200 whitespace-pre-line">{{ $issue->description }}</div>
                                    </div>
                                @empty
                                    <div class="rounded-2xl border border-gray-100 bg-gray-50 px-4 py-3 text-sm text-gray-700 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-200">
                                        No issues reported.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <div class="mt-6 border-t border-gray-100 pt-5 dark:border-gray-800">
                            <div class="text-sm font-semibold">Proof of delivery</div>
                            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                @forelse (($delivery->proofs ?? collect())->sortByDesc('id')->take(4) as $proof)
                                    <a href="{{ asset('storage/'.$proof->file_path) }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-2xl border border-gray-100 bg-white dark:border-gray-800 dark:bg-gray-900">
                                        <img src="{{ asset('storage/'.$proof->file_path) }}" alt="Proof photo" class="h-32 w-full object-cover" loading="lazy" />
                                        <div class="px-4 py-2 text-xs text-gray-500 dark:text-gray-400">{{ $proof->created_at?->format('M d, H:i') }}</div>
                                    </a>
                                @empty
                                    <div class="rounded-2xl border border-gray-100 bg-gray-50 px-4 py-3 text-sm text-gray-700 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-200 sm:col-span-2">
                                        No proof uploaded yet.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @else
                        <div class="text-sm font-semibold">Chat with rider</div>
                        <div class="mt-2 text-sm text-gray-700 dark:text-gray-200">No delivery record yet.</div>
                    @endif
                </x-ui.card>
            </div>
        </div>
    </div>
</x-app-layout>
