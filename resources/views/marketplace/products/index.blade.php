<x-market-layout>
    <div class="grid gap-6 lg:grid-cols-12">
        <aside class="lg:col-span-3">
            <div class="sticky top-24 space-y-4">
                <div class="rounded-3xl bg-white p-5 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
                    <div class="text-sm font-black">Filters</div>

                    <form class="mt-4 space-y-4" method="GET" action="{{ route('products.index') }}">
                        <div>
                            <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">Search</label>
                            <input name="q" value="{{ $search }}" class="mt-1 w-full rounded-2xl border-gray-200 bg-white text-sm text-gray-900 focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100" placeholder="e.g. rice, cable..." />
                        </div>

                        <div>
                            <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">Category</label>
                            <select name="category" class="mt-1 w-full rounded-2xl border-gray-200 bg-white text-sm text-gray-900 focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100">
                                <option value="">All</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->slug }}" @selected($categorySlug === $category->slug)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">Sort</label>
                            <select name="sort" class="mt-1 w-full rounded-2xl border-gray-200 bg-white text-sm text-gray-900 focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100">
                                <option value="latest" @selected($sort === 'latest')>Latest</option>
                                <option value="price_asc" @selected($sort === 'price_asc')>Price: Low to High</option>
                                <option value="price_desc" @selected($sort === 'price_desc')>Price: High to Low</option>
                            </select>
                        </div>

                        <button class="w-full rounded-2xl bg-market-orange px-4 py-3 text-sm font-bold text-white hover:bg-market-orange/90">
                            Apply
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <section class="lg:col-span-9">
            <div class="flex items-center justify-between">
                <h1 class="text-lg font-black">Products</h1>
                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $products->total() }} items</div>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                @forelse ($products as $product)
                    <x-market.product-card :product="$product" />
                @empty
                    <div class="col-span-full rounded-3xl border border-dashed border-gray-200 bg-white p-8 text-center text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                        No products found.
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $products->links() }}
            </div>
        </section>
    </div>
</x-market-layout>
