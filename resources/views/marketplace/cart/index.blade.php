<x-market-layout>
    <div class="flex items-center justify-between">
        <h1 class="text-lg font-black">My Cart</h1>
        <a href="{{ route('products.index') }}" class="text-sm font-semibold text-market-orange hover:underline">Continue shopping</a>
    </div>

    @if ($items->isEmpty())
        <div class="mt-6 rounded-3xl border border-dashed border-gray-200 bg-white p-10 text-center dark:border-gray-800 dark:bg-gray-900">
            <div class="text-sm font-semibold text-gray-700 dark:text-gray-200">Your cart is empty.</div>
            <a href="{{ route('products.index') }}" class="mt-4 inline-flex rounded-2xl bg-market-orange px-5 py-3 text-sm font-black text-white hover:bg-market-orange/90">
                Browse products
            </a>
        </div>
    @else
        <div class="mt-6 grid gap-6 lg:grid-cols-12">
            <section class="lg:col-span-8">
                <div class="overflow-hidden rounded-3xl bg-white shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($items as $item)
                            @php
                                $product = $item->product;
                                $flashSale = $product->activeFlashSale ?? null;
                                $unit = $flashSale ? (float) $flashSale->flash_price : (float) $product->price;
                                $line = $unit * (int) $item->quantity;
                            @endphp
                            <div class="flex gap-4 p-4 sm:p-5">
                                <div class="h-20 w-20 overflow-hidden rounded-2xl bg-gray-100 dark:bg-gray-800">
                                    @if ($product->thumbnail_path)
                                        <img class="h-full w-full object-cover" src="{{ asset('storage/'.$product->thumbnail_path) }}" alt="{{ $product->name }}" />
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <a href="{{ route('products.show', $product) }}" class="line-clamp-2 text-sm font-bold text-gray-900 hover:text-market-orange dark:text-gray-100">
                                                {{ $product->name }}
                                            </a>
                                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $product->shop->name }}</div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-sm font-black text-market-orange">&#8369;{{ number_format($line, 2) }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">&#8369;{{ number_format($unit, 2) }} each</div>
                                        </div>
                                    </div>

                                    <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                                        <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">Qty</label>
                                            <input type="number" name="quantity" value="{{ (int) $item->quantity }}" min="1" max="999" class="w-24 rounded-2xl border-gray-200 bg-white text-sm text-gray-900 focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100" />
                                            <button class="rounded-2xl bg-gray-900 px-3 py-2 text-xs font-bold text-white hover:bg-gray-800">Update</button>
                                        </form>

                                        <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-2xl border border-gray-200 bg-white px-3 py-2 text-xs font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-200 dark:hover:bg-gray-800">
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <aside class="lg:col-span-4">
                @php
                    $subtotal = $items->sum(function ($i) {
                        $p = $i->product;
                        $fs = $p->activeFlashSale ?? null;
                        $unit = $fs ? (float) $fs->flash_price : (float) $p->price;
                        return $unit * (int) $i->quantity;
                    });
                @endphp
                <div class="sticky top-24 rounded-3xl bg-white p-6 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
                    <div class="text-sm font-black">Order Summary</div>
                    <div class="mt-4 space-y-2 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Subtotal</span>
                            <span class="font-bold">&#8369;{{ number_format((float) $subtotal, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Shipping</span>
                            <span class="font-bold">&#8369;0.00</span>
                        </div>
                        <div class="h-px bg-gray-100 dark:bg-gray-800"></div>
                        <div class="flex items-center justify-between text-base">
                            <span class="font-black">Total</span>
                            <span class="font-black text-market-orange">&#8369;{{ number_format((float) $subtotal, 2) }}</span>
                        </div>
                    </div>

                    <a href="{{ route('checkout.create') }}" class="mt-5 block rounded-2xl bg-market-orange px-4 py-3 text-center text-sm font-black text-white hover:bg-market-orange/90">
                        Checkout
                    </a>

                    <div class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                        Tip: checkout is currently per-shop (one shop at a time).
                    </div>
                </div>
            </aside>
        </div>
    @endif
</x-market-layout>
