<x-market-layout>
    <div class="grid gap-6 lg:grid-cols-12">
        <section class="lg:col-span-7">
            <div class="overflow-hidden rounded-3xl bg-white shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
                <div class="aspect-square bg-gray-100 dark:bg-gray-800">
                    @if ($product->thumbnail_path)
                        <img src="{{ asset('storage/'.$product->thumbnail_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover" />
                    @else
                        <div class="grid h-full w-full place-items-center text-sm text-gray-400 dark:text-gray-500">No image</div>
                    @endif
                </div>

                @if ($product->images->isNotEmpty())
                    <div class="grid grid-cols-5 gap-2 p-4">
                        @foreach ($product->images->take(5) as $img)
                            <div class="aspect-square overflow-hidden rounded-2xl bg-gray-100 dark:bg-gray-800">
                                <img src="{{ asset('storage/'.$img->path) }}" class="h-full w-full object-cover" loading="lazy" />
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <aside class="lg:col-span-5">
            <div class="rounded-3xl bg-white p-6 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
                <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">{{ $product->category?->name ?? 'Uncategorized' }}</div>
                <h1 class="mt-1 text-2xl font-black">{{ $product->name }}</h1>

                @php
                    $flashSale = $product->activeFlashSale;
                    $price = $flashSale ? (float) $flashSale->flash_price : (float) $product->price;
                @endphp

                <div class="mt-4 flex items-end gap-3">
                    <div class="text-3xl font-black text-market-orange">&#8369;{{ number_format($price, 2) }}</div>
                    @if ($flashSale)
                        <div class="rounded-xl bg-gray-900 px-3 py-1 text-xs font-bold text-white">
                            Flash sale &middot; Left {{ $flashSale->remaining_stock }}
                        </div>
                    @elseif ($product->compare_at_price)
                        <div class="text-sm text-gray-400 line-through dark:text-gray-500">&#8369;{{ number_format((float) $product->compare_at_price, 2) }}</div>
                    @endif
                </div>

                <div class="mt-3 flex items-center justify-between text-sm text-gray-600 dark:text-gray-400">
                    <div>Stock: <span class="font-semibold text-gray-900 dark:text-gray-100">{{ (int) $product->stock }}</span></div>
                    <a href="{{ route('shops.show', $product->shop) }}" class="font-semibold text-market-orange hover:underline">{{ $product->shop->name }}</a>
                </div>

                <div class="mt-5">
                    <form action="{{ route('cart.store') }}" method="POST" class="flex gap-3">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}" />
                        <input type="number" name="quantity" min="1" max="999" value="1" class="w-24 rounded-2xl border-gray-200 bg-white text-sm text-gray-900 focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100" />
                        <button class="flex-1 rounded-2xl bg-market-orange px-4 py-3 text-sm font-black text-white hover:bg-market-orange/90">
                            Add to Cart
                        </button>
                    </form>

                    @auth
                        <form action="{{ route('wishlist.toggle', $product) }}" method="POST" class="mt-3">
                            @csrf
                            <button class="w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm font-bold text-gray-800 hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-200 dark:hover:bg-gray-800">
                                Save to Wishlist
                            </button>
                        </form>
                    @endauth
                </div>

                @if ($product->description)
                    <div class="mt-6">
                        <div class="text-sm font-black">Description</div>
                        <div class="mt-2 whitespace-pre-line text-sm text-gray-700 dark:text-gray-300">{{ $product->description }}</div>
                    </div>
                @endif
            </div>
        </aside>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        @auth
            <x-reviews.form :shop-id="$product->shop_id" :product-id="$product->id" />
        @endauth
        <x-reviews.list :reviews="$product->reviews()->where('is_approved', true)->with('user')->latest()->get()" />
    </div>
</x-market-layout>
