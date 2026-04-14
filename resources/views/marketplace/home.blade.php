<x-market-layout>
    <div class="grid gap-6">
        <!-- Hero / Promo -->
        <section class="overflow-hidden rounded-3xl bg-gradient-to-r from-market-orange to-orange-400 text-white shadow-sm">
            <div class="grid gap-6 p-6 sm:grid-cols-2 sm:items-center sm:p-10">
                <div>
                    <div class="inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-xs font-semibold">
                        Mini Shopee for local shops
                    </div>
                    <h1 class="mt-3 text-3xl font-black leading-tight sm:text-4xl">
                        Discover nearby stores.<br class="hidden sm:block" />
                        Get deals fast.
                    </h1>
                    <p class="mt-3 text-sm text-white/90 sm:text-base">
                        Browse categories, flash sales, and top local sellers—all in one marketplace.
                    </p>
                    <div class="mt-5 flex flex-wrap gap-3">
                        <a href="{{ route('products.index') }}" class="rounded-2xl bg-white px-5 py-3 text-sm font-bold text-gray-900 shadow-sm hover:bg-white/95">
                            Shop Now
                        </a>
                        @auth
                            <a href="{{ route('seller.apply') }}" class="rounded-2xl bg-black/20 px-5 py-3 text-sm font-bold text-white ring-1 ring-white/30 hover:bg-black/30">
                                Become a Seller
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="rounded-2xl bg-black/20 px-5 py-3 text-sm font-bold text-white ring-1 ring-white/30 hover:bg-black/30">
                                Become a Seller
                            </a>
                        @endauth
                    </div>
                </div>
                <div class="hidden sm:block">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="rounded-3xl bg-white/15 p-4 backdrop-blur">
                            <div class="text-xs font-semibold text-white/80">Fast checkout</div>
                            <div class="mt-2 text-2xl font-black">1–2 taps</div>
                        </div>
                        <div class="rounded-3xl bg-white/15 p-4 backdrop-blur">
                            <div class="text-xs font-semibold text-white/80">Local deals</div>
                            <div class="mt-2 text-2xl font-black">Daily</div>
                        </div>
                        <div class="col-span-2 rounded-3xl bg-white/15 p-4 backdrop-blur">
                            <div class="text-xs font-semibold text-white/80">Orange marketplace style</div>
                            <div class="mt-2 text-2xl font-black">Mobile-first</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Categories -->
        <section class="rounded-3xl bg-white p-5 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900 sm:p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-black">Categories</h2>
                <a href="{{ route('products.index') }}" class="text-sm font-semibold text-market-orange hover:underline">View all</a>
            </div>

            <div class="mt-4 grid grid-cols-3 gap-3 sm:grid-cols-6">
                @foreach ($categories as $category)
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="group flex flex-col items-center gap-2 rounded-2xl border border-gray-100 bg-gray-50 p-3 text-center hover:bg-white hover:shadow-sm dark:border-gray-800 dark:bg-gray-800/40 dark:hover:bg-gray-900">
                        <div class="grid h-12 w-12 place-items-center rounded-2xl bg-white shadow-sm ring-1 ring-gray-100 group-hover:ring-market-orange/30 dark:bg-gray-950 dark:ring-gray-800">
                            <span class="text-lg font-black text-market-orange">{{ strtoupper(mb_substr($category->name, 0, 1)) }}</span>
                        </div>
                        <div class="text-xs font-semibold text-gray-700 line-clamp-2 dark:text-gray-200">{{ $category->name }}</div>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- Flash Sale -->
        <section class="rounded-3xl bg-white p-5 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900 sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-black">Flash Sale</h2>
                    <p class="text-xs text-gray-500">Limited-time discounts · Limited stock</p>
                </div>
                @if ($flashSales->first())
                    <x-market.countdown :to="$flashSales->first()->ends_at" />
                @endif
            </div>

            @if ($flashSales->isEmpty())
                <div class="mt-4 rounded-2xl border border-dashed border-gray-200 bg-gray-50 p-6 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-800/40 dark:text-gray-300">
                    No active flash sales right now.
                </div>
            @else
                <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-5">
                    @foreach ($flashSales as $flash)
                        @php($product = $flash->product)
                        @if ($product)
                            <div class="group overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-gray-800 dark:bg-gray-900">
                                <a href="{{ route('products.show', $product) }}" class="block">
                                    <div class="relative aspect-square bg-gray-100 dark:bg-gray-800">
                                        @if ($product->thumbnail_path)
                                            <img src="{{ asset('storage/'.$product->thumbnail_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover" loading="lazy" />
                                        @else
                                            <div class="grid h-full w-full place-items-center text-xs text-gray-400 dark:text-gray-500">No image</div>
                                        @endif
                                        <div class="absolute left-3 top-3 rounded-xl bg-gray-900 px-2 py-1 text-xs font-bold text-white">Flash</div>
                                    </div>
                                    <div class="p-3">
                                        <div class="line-clamp-2 min-h-[2.5rem] text-sm font-semibold text-gray-900 group-hover:text-market-orange dark:text-gray-100">
                                            {{ $product->name }}
                                        </div>
                                        <div class="mt-2 flex items-end justify-between">
                                            <div>
                                                <div class="text-base font-extrabold text-market-orange">₱{{ number_format((float) $flash->flash_price, 2) }}</div>
                                                <div class="text-xs text-gray-400 line-through dark:text-gray-500">₱{{ number_format((float) $product->price, 2) }}</div>
                                            </div>
                                            <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">Left: {{ $flash->remaining_stock }}</div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Featured Products -->
        <section class="rounded-3xl bg-white p-5 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900 sm:p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-black">Featured Products</h2>
                <a href="{{ route('products.index') }}" class="text-sm font-semibold text-market-orange hover:underline">See more</a>
            </div>
            <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-6">
                @foreach ($featuredProducts as $product)
                    <x-market.product-card :product="$product" />
                @endforeach
            </div>
        </section>

        <!-- Popular Shops -->
        <section class="rounded-3xl bg-white p-5 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900 sm:p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-black">Popular Shops</h2>
                <span class="text-xs text-gray-500">Top local sellers</span>
            </div>
            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($popularShops as $shop)
                    <a href="{{ route('shops.show', $shop) }}" class="group flex items-center gap-4 rounded-2xl border border-gray-100 bg-gray-50 p-4 hover:bg-white hover:shadow-sm dark:border-gray-800 dark:bg-gray-800/40 dark:hover:bg-gray-900">
                        <div class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-white shadow-sm ring-1 ring-gray-100 group-hover:ring-market-orange/30 dark:bg-gray-950 dark:ring-gray-800">
                            <span class="text-sm font-black text-market-orange">{{ strtoupper(mb_substr($shop->name, 0, 2)) }}</span>
                        </div>
                        <div class="min-w-0">
                            <div class="truncate text-sm font-bold text-gray-900 group-hover:text-market-orange dark:text-gray-100">{{ $shop->name }}</div>
                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                Rating: {{ number_format((float) ($shop->reviews_avg_rating ?? 0), 1) }} / 5
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
</x-market-layout>
