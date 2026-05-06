<x-market-layout>
    <div class="rounded-3xl bg-white p-6 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="grid h-14 w-14 place-items-center rounded-3xl bg-gray-50 text-market-orange shadow-sm ring-1 ring-gray-100 dark:bg-gray-950 dark:ring-gray-800">
                    <span class="text-lg font-black">{{ strtoupper(mb_substr($shop->name, 0, 2)) }}</span>
                </div>
                <div>
                    <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">Shop</div>
                    <h1 class="text-xl font-black">{{ $shop->name }}</h1>
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Rating: {{ number_format((float) ($shop->reviews_avg_rating ?? 0), 1) }} / 5
                        @if ($shop->city) · {{ $shop->city }} @endif
                    </div>
                </div>
            </div>
            <a href="{{ route('products.index') }}" class="rounded-2xl bg-market-orange px-4 py-3 text-sm font-black text-white hover:bg-market-orange/90">
                Browse All Products
            </a>
        </div>
        @if ($shop->description)
            <div class="mt-4 text-sm text-gray-700 dark:text-gray-300">{{ $shop->description }}</div>
        @endif
    </div>

    <div class="mt-6">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-black">Products</h2>
            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $products->total() }} items</div>
        </div>
        <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-6">
            @foreach ($products as $product)
                <x-market.product-card :product="$product" />
            @endforeach
        </div>
        <div class="mt-6">{{ $products->links() }}</div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        @auth
            <x-reviews.form :shop-id="$shop->id" />
        @endauth
        <x-reviews.list :reviews="$shop->reviews()->where('is_approved', true)->with('user')->latest()->get()" />
    </div>
</x-market-layout>
