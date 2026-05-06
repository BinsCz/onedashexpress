<x-market-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-black">Search Results</h1>
        @if(request('q'))
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Showing results for "{{ request('q') }}"</p>
        @endif
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        <aside class="lg:col-span-3">
            <form method="GET" action="{{ route('search') }}" class="rounded-3xl bg-white p-6 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
                <h2 class="text-sm font-black uppercase tracking-wider text-gray-500">Filters</h2>

                <div class="mt-4">
                    <label for="q" class="block text-sm font-semibold">Search</label>
                    <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Product name..." class="mt-2 w-full rounded-2xl border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                </div>

                <div class="mt-4">
                    <label for="category" class="block text-sm font-semibold">Category</label>
                    <select id="category" name="category" class="mt-2 w-full rounded-2xl border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-semibold">Price Range</label>
                    <div class="mt-2 flex gap-2">
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="w-full rounded-2xl border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-full rounded-2xl border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    </div>
                </div>

                <div class="mt-4">
                    <label for="sort" class="block text-sm font-semibold">Sort By</label>
                    <select id="sort" name="sort" class="mt-2 w-full rounded-2xl border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name</option>
                    </select>
                </div>

                <button type="submit" class="mt-4 w-full rounded-full bg-market-orange py-3 font-bold text-white hover:bg-orange-600">
                    Apply Filters
                </button>
            </form>
        </aside>

        <section class="lg:col-span-9">
            @if($products->isEmpty())
                <div class="rounded-3xl bg-white p-12 text-center shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
                    <p class="text-gray-600 dark:text-gray-400">No products found</p>
                </div>
            @else
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($products as $product)
                        <a href="{{ route('products.show', $product->slug) }}" class="group overflow-hidden rounded-3xl bg-white shadow-sm transition hover:shadow-lg dark:border dark:border-gray-800 dark:bg-gray-900">
                            <div class="aspect-square overflow-hidden bg-gray-100 dark:bg-gray-800">
                                @if($product->thumbnail_path)
                                    <img src="{{ asset('storage/'.$product->thumbnail_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition group-hover:scale-105">
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="truncate font-bold">{{ $product->name }}</h3>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $product->shop->name }}</p>
                                <div class="mt-2 flex items-center gap-2">
                                    @if($product->activeFlashSale)
                                        <span class="text-lg font-black text-market-orange">&#8369;{{ number_format($product->activeFlashSale->flash_price, 2) }}</span>
                                        <span class="text-sm text-gray-500 line-through">&#8369;{{ number_format($product->price, 2) }}</span>
                                    @else
                                        <span class="text-lg font-black text-market-orange">&#8369;{{ number_format($product->price, 2) }}</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $products->links() }}
                </div>
            @endif
        </section>
    </div>
</x-market-layout>
