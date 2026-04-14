<x-market-layout>
    <div class="flex items-center justify-between">
        <h1 class="text-lg font-black">Wishlist</h1>
        <a href="{{ route('products.index') }}" class="text-sm font-semibold text-market-orange hover:underline">Browse products</a>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-6">
        @forelse ($items as $wish)
            <x-market.product-card :product="$wish->product" />
        @empty
            <div class="col-span-full rounded-3xl border border-dashed border-gray-200 bg-white p-10 text-center text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                No saved products yet.
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $items->links() }}
    </div>
</x-market-layout>
