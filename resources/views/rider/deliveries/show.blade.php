<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header 
            :title="($delivery->tracking_number ?? ('DEL-'.$delivery->id))" 
            subtitle="Delivery details"
        >
            <x-slot name="actions">
                <a href="{{ route('rider.deliveries.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 shadow-sm transition hover:shadow-md hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6" />
                    </svg>
                    Back
                </a>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    @php
        $address = (array) ($delivery->order->shipping_address ?? []);
        $addressLine = trim(($address['line1'] ?? '').' '.($address['city'] ?? ''));
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        <x-flash-messages />

        <!-- STATUS HEADER -->
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center gap-3">
                <x-delivery-status-badge :status="$delivery->status" />
                <div class="text-sm text-gray-600 dark:text-gray-300">
                    {{ $delivery->order->shop->name ?? '—' }} · {{ $delivery->order->order_number ?? '' }}
                </div>
            </div>
        </div>

        <!-- MAIN GRID -->
        <div class="grid gap-6 lg:grid-cols-12">

            <!-- LEFT SIDE -->
            <div class="lg:col-span-8 space-y-6">

                <!-- STOPS -->
                <x-ui.card class="shadow-sm border border-gray-100 dark:border-gray-800">
                    <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-800">
                        <h2 class="text-sm font-bold">Stops</h2>
                    </div>

                    <div class="grid gap-4 p-6 sm:grid-cols-2">

                        <!-- PICKUP -->
                        <div class="rounded-2xl border border-gray-100 bg-gray-50 p-5 shadow-sm dark:border-gray-800 dark:bg-gray-950">
                            <div class="text-xs font-bold uppercase tracking-wider text-gray-500">Pickup</div>
                            <div class="mt-2 text-sm font-semibold">{{ $delivery->order->shop->name ?? '—' }}</div>
                            <div class="mt-1 text-xs text-gray-500">Order {{ $delivery->order->order_number ?? '' }}</div>
                        </div>

                        <!-- DROPOFF -->
                        <div class="rounded-2xl border border-gray-100 bg-gray-50 p-5 shadow-sm dark:border-gray-800 dark:bg-gray-950">
                            <div class="text-xs font-bold uppercase tracking-wider text-gray-500">Drop-off</div>

                            <div class="mt-2 text-sm font-semibold">{{ $address['name'] ?? '—' }}</div>
                            <div class="mt-1 text-xs text-gray-500">{{ $address['phone'] ?? '' }}</div>

                            <div class="mt-2 text-sm text-gray-800 dark:text-gray-200">
                                {{ $address['line1'] ?? '' }}
                            </div>
                            <div class="text-xs text-gray-500">{{ $address['city'] ?? '' }}</div>

                            <div class="mt-3 flex gap-2">
                                @if (!empty($address['phone']))
                                    <a href="tel:{{ $address['phone'] }}"
                                       class="rounded-xl bg-gray-900 px-3 py-2 text-xs font-bold text-white hover:bg-gray-800">
                                        Call
                                    </a>
                                @endif
                            </div>
                        </div>

                    </div>
                </x-ui.card>

                <!-- ITEMS -->
                <x-ui.card class="shadow-sm border border-gray-100 dark:border-gray-800">
                    <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-800">
                        <h2 class="text-sm font-bold">Order items</h2>
                    </div>

                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($delivery->order->items as $item)
                            <div class="flex items-center justify-between px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-900 transition">
                                <div class="flex items-center gap-3">
                                    <div class="h-12 w-12 rounded-xl bg-gray-100 overflow-hidden dark:bg-gray-800">
                                        @if ($item->product?->thumbnail_path)
                                            <img src="{{ asset('storage/'.$item->product->thumbnail_path) }}"
                                                 class="h-full w-full object-cover" />
                                        @endif
                                    </div>
                                    <div class="text-sm font-semibold">{{ $item->product_name }}</div>
                                </div>
                                <div class="text-xs text-gray-500">Qty {{ $item->quantity }}</div>
                            </div>
                        @endforeach
                    </div>
                </x-ui.card>

                <!-- CHAT -->
                <x-ui.card class="shadow-sm border border-gray-100 dark:border-gray-800">
                    @include('partials.delivery-chat', [
                        'delivery' => $delivery,
                        'title' => 'Chat with customer',
                        'subtitle' => $delivery->order->customer->name ?? ($address['name'] ?? 'Customer'),
                        'counterpartPhone' => $address['phone'] ?? null,
                        'postUrl' => route('rider.deliveries.messages.store', $delivery),
                        'quickMessages' => [
                            "I'm on my way.",
                            "I'm near your location.",
                            "I'm having trouble finding your address.",
                        ],
                    ])
                </x-ui.card>

                <!-- ETA -->
                <x-ui.card class="shadow-sm border border-gray-100 dark:border-gray-800">
                    <h2 class="text-sm font-bold">ETA</h2>

                    <div class="mt-3 rounded-2xl border border-gray-100 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-950">
                        <div class="flex justify-between text-sm">
                            <span class="font-semibold">Current ETA</span>
                            <span class="text-xs text-gray-500">
                                {{ $delivery->estimated_delivery_at?->format('M d, H:i') ?? '—' }}
                            </span>
                        </div>
                    </div>
                </x-ui.card>

            </div>

            <!-- RIGHT SIDE -->
            <div class="lg:col-span-4 space-y-6">

                <x-ui.card class="shadow-sm border border-gray-100 dark:border-gray-800">
                    <h2 class="text-sm font-bold">Timeline</h2>

                    <div class="mt-4 space-y-3 text-sm">
                        @foreach ([
                            'Preparing' => $delivery->preparing_at,
                            'Picked up' => $delivery->picked_up_at,
                            'Out for delivery' => $delivery->out_for_delivery_at,
                            'Delivered' => $delivery->delivered_at
                        ] as $label => $time)
                            <div class="flex justify-between">
                                <span class="font-semibold">{{ $label }}</span>
                                <span class="text-xs text-gray-500">
                                    {{ $time?->format('M d, H:i') ?? '—' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </x-ui.card>

                <x-ui.card class="shadow-sm border border-gray-100 dark:border-gray-800">
                    <h2 class="text-sm font-bold">Actions</h2>

                    @if ($next)
                        <form method="POST" action="{{ route('rider.deliveries.update', $delivery) }}" class="mt-4">
                            @csrf
                            @method('PUT')

                            <input type="hidden" name="status" value="{{ $next }}">

                            <button class="w-full rounded-xl px-4 py-3 text-sm font-bold text-white {{ $nextBtnClass }} shadow-md hover:shadow-lg transition">
                                {{ $nextLabel }}
                            </button>
                        </form>
                    @endif
                </x-ui.card>

            </div>
        </div>
    </div>
</x-app-layout>