<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-black text-xl text-gray-800 leading-tight">{{ $order->order_number }}</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-bold text-market-orange hover:underline">Back</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />

            <div class="grid gap-6 lg:grid-cols-12">
                <div class="lg:col-span-8 rounded-2xl bg-white shadow-sm overflow-hidden">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <div class="text-sm font-black">Items</div>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach ($order->items as $item)
                            <div class="px-6 py-4 flex items-center justify-between">
                                <div class="min-w-0">
                                    <div class="text-sm font-semibold truncate">{{ $item->product_name }}</div>
                                    <div class="text-xs text-gray-500">Qty {{ (int) $item->quantity }}</div>
                                </div>
                                <div class="text-sm font-black text-market-orange">₱{{ number_format((float) $item->line_total, 2) }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-4 space-y-4">
                    <div class="rounded-2xl bg-white p-6 shadow-sm text-sm">
                        <div class="font-black">Customer</div>
                        <div class="mt-2">{{ $order->customer->email ?? '' }}</div>
                        <div class="mt-3 font-black">Shop</div>
                        <div class="mt-2">{{ $order->shop->name ?? '' }}</div>
                    </div>

                    <div class="rounded-2xl bg-white p-6 shadow-sm">
                        <div class="text-sm font-black">Update Status</div>
                        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="mt-4 space-y-3">
                            @csrf
                            @method('PUT')
                            <div>
                                <label class="text-xs font-semibold text-gray-600">Assign rider (optional)</label>
                                <select name="rider_id" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20">
                                    <option value="">—</option>
                                    @foreach (($riders ?? collect()) as $rider)
                                        <option value="{{ $rider->id }}" @selected(optional($order->delivery)->rider_id === $rider->id)>{{ $rider->name }} ({{ $rider->email }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <select name="status" class="w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20">
                                @foreach (['pending','processing','out_for_delivery','delivered','cancelled'] as $s)
                                    <option value="{{ $s }}" @selected($order->status->value === $s)>{{ str_replace('_', ' ', $s) }}</option>
                                @endforeach
                            </select>
                            <button class="w-full rounded-2xl bg-gray-900 px-4 py-3 text-sm font-black text-white hover:bg-gray-800">Save</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
