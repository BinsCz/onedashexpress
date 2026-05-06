<x-market-layout>
    <div class="grid gap-6">
        <!-- Hero / Promo -->
        <section class="overflow-hidden rounded-3xl bg-gradient-to-r from-orange-500 via-red-500 to-orange-600 text-white shadow-xl border-2 border-orange-300">
            <div class="grid gap-6 p-6 sm:grid-cols-2 sm:items-center sm:p-10">
                <div>
                    <div class="inline-flex items-center rounded-full bg-white/20 px-4 py-1.5 text-xs font-bold backdrop-blur-sm border border-white/30">
                        🛍️ Mini Shopee for local shops
                    </div>
                    <h1 class="mt-4 text-4xl font-black leading-tight sm:text-5xl drop-shadow-lg">
                        Discover nearby stores.<br class="hidden sm:block" />
                        Get deals fast.
                    </h1>
                    <p class="mt-4 text-base text-white/95 sm:text-lg font-medium">
                        Browse categories, flash sales, and top local sellers—all in one marketplace.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('products.index') }}" class="rounded-2xl bg-white px-6 py-3 text-sm font-black text-market-red shadow-lg hover:bg-gray-50 hover:shadow-xl hover:scale-105 transition-all duration-200">
                            Shop Now
                        </a>
                        @auth
                            <a href="{{ route('seller.apply') }}" class="rounded-2xl bg-white/10 px-6 py-3 text-sm font-bold text-white ring-2 ring-white/50 hover:bg-white/20 hover:shadow-lg backdrop-blur-sm transition-all duration-200">
                                Become a Seller
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="rounded-2xl bg-white/10 px-6 py-3 text-sm font-bold text-white ring-2 ring-white/50 hover:bg-white/20 hover:shadow-lg backdrop-blur-sm transition-all duration-200">
                                Become a Seller
                            </a>
                        @endauth
                    </div>
                </div>
                <div class="hidden sm:block">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="rounded-3xl bg-white/15 p-5 backdrop-blur-sm border border-white/20 hover:bg-white/25 hover:scale-105 transition-all duration-200">
                            <div class="text-xs font-bold text-white/90">Fast checkout</div>
                            <div class="mt-2 text-3xl font-black">1–2 taps</div>
                        </div>
                        <div class="rounded-3xl bg-white/15 p-5 backdrop-blur-sm border border-white/20 hover:bg-white/25 hover:scale-105 transition-all duration-200">
                            <div class="text-xs font-bold text-white/90">Local deals</div>
                            <div class="mt-2 text-3xl font-black">Daily</div>
                        </div>
                        <div class="col-span-2 rounded-3xl bg-white/15 p-5 backdrop-blur-sm border border-white/20 hover:bg-white/25 hover:scale-105 transition-all duration-200">
                            <div class="text-xs font-bold text-white/90">Orange marketplace style</div>
                            <div class="mt-2 text-3xl font-black">Mobile-first</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Categories -->
        <section class="rounded-3xl bg-white p-5 shadow-md border-2 border-orange-100 hover:border-orange-200 hover:shadow-lg transition-all duration-200 dark:border dark:border-gray-800 dark:bg-gray-900 sm:p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-black text-market-red dark:text-red-400">Categories</h2>
                <a href="{{ route('products.index') }}" class="text-sm font-bold text-market-orange hover:text-market-red hover:underline transition-colors">View all →</a>
            </div>

            <div class="mt-4 grid grid-cols-3 gap-3 sm:grid-cols-6">
                @foreach ($categories as $category)
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="group flex flex-col items-center gap-2 rounded-2xl border-2 border-orange-100 bg-orange-50 p-3 text-center hover:bg-white hover:shadow-md hover:border-orange-300 hover:scale-105 transition-all duration-200 dark:border-gray-800 dark:bg-gray-800/40 dark:hover:bg-gray-900">
                        <div class="grid h-12 w-12 place-items-center rounded-2xl bg-gradient-to-br from-orange-500 to-red-500 shadow-md group-hover:scale-110 transition-transform duration-200">
                            <span class="text-lg font-black text-white">{{ strtoupper(mb_substr($category->name, 0, 1)) }}</span>
                        </div>
                        <div class="text-xs font-bold text-market-red line-clamp-2 dark:text-red-400">{{ $category->name }}</div>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- Flash Sale -->
        <section class="rounded-3xl bg-white p-5 shadow-md border-2 border-orange-100 hover:border-orange-200 hover:shadow-lg transition-all duration-200 dark:border dark:border-gray-800 dark:bg-gray-900 sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-black text-market-red dark:text-red-400">⚡ Flash Sale</h2>
                    <p class="text-xs text-gray-600 dark:text-gray-400 font-semibold">Limited-time discounts · Limited stock</p>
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
        <section class="rounded-3xl bg-white p-5 shadow-md border-2 border-orange-100 hover:border-orange-200 hover:shadow-lg transition-all duration-200 dark:border dark:border-gray-800 dark:bg-gray-900 sm:p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-black text-market-red dark:text-red-400">Featured Products</h2>
                <a href="{{ route('products.index') }}" class="text-sm font-bold text-market-orange hover:text-market-red hover:underline transition-colors">See more →</a>
            </div>
            <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-6">
                @foreach ($featuredProducts as $product)
                    <x-market.product-card :product="$product" />
                @endforeach
            </div>
        </section>

        <!-- Popular Shops -->
        <section class="rounded-3xl bg-white p-5 shadow-md border-2 border-orange-100 hover:border-orange-200 hover:shadow-lg transition-all duration-200 dark:border dark:border-gray-800 dark:bg-gray-900 sm:p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-black text-market-red dark:text-red-400">Popular Shops</h2>
                <span class="text-xs text-gray-600 dark:text-gray-400 font-semibold">⭐ Top local sellers</span>
            </div>
            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($popularShops as $shop)
                    <a href="{{ route('shops.show', $shop) }}" class="group flex items-center gap-4 rounded-2xl border-2 border-orange-100 bg-orange-50 p-4 hover:bg-white hover:shadow-md hover:border-orange-300 hover:scale-105 transition-all duration-200 dark:border-gray-800 dark:bg-gray-800/40 dark:hover:bg-gray-900">
                        <div class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-orange-500 to-red-500 shadow-md group-hover:scale-110 transition-transform duration-200">
                            <span class="text-sm font-black text-white">{{ strtoupper(mb_substr($shop->name, 0, 2)) }}</span>
                        </div>
                        <div class="min-w-0">
                            <div class="truncate text-sm font-bold text-market-red group-hover:text-red-700 dark:text-red-400 dark:group-hover:text-red-300">{{ $shop->name }}</div>
                            <div class="mt-1 text-xs text-gray-600 dark:text-gray-400 font-semibold">
                                ⭐ {{ number_format((float) ($shop->reviews_avg_rating ?? 0), 1) }} / 5
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
</x-market-layout>
