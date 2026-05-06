@props(['product'])

@php
    $flashSale = $product->activeFlashSale ?? null;
    $price = $flashSale ? (float) $flashSale->flash_price : (float) $product->price;
    $compareAt = (float) ($product->compare_at_price ?? 0);
    $discountPercent = ($compareAt > 0 && $compareAt > $price) ? (int) round((($compareAt - $price) / $compareAt) * 100) : null;
@endphp

<a href="{{ route('products.show', $product) }}" class="group block overflow-hidden rounded-2xl border border-orange-100 bg-white shadow-sm transition-all duration-200 hover:-translate-y-1 hover:shadow-lg hover:border-orange-200 dark:border-gray-800 dark:bg-gray-900 dark:hover:border-orange-900/30">
    <div class="relative aspect-square bg-gray-100 dark:bg-gray-800">
        @if ($product->thumbnail_path)
            <img src="{{ asset('storage/'.$product->thumbnail_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover" loading="lazy" />
        @else
            <div class="grid h-full w-full place-items-center text-xs text-gray-400 dark:text-gray-500">No image</div>
        @endif

        @if ($discountPercent)
            <div class="absolute left-3 top-3 rounded-xl bg-market-orange px-2 py-1 text-xs font-bold text-white shadow-sm">
                -{{ $discountPercent }}%
            </div>
        @elseif ($flashSale)
            <div class="absolute left-3 top-3 rounded-xl bg-gray-900 px-2 py-1 text-xs font-bold text-white shadow-sm">
                Flash
            </div>
        @endif
    </div>

    <div class="p-3">
        <div class="line-clamp-2 min-h-[2.5rem] text-sm font-semibold text-gray-900 group-hover:text-market-red dark:text-gray-100 dark:group-hover:text-red-400 transition-colors duration-200">
            {{ $product->name }}
        </div>

        <div class="mt-2 flex items-end justify-between gap-2">
            <div class="flex flex-col">
                <div class="text-base font-extrabold text-market-orange">
                    &#8369;{{ number_format($price, 2) }}
                </div>
                @if ($compareAt > 0 && $compareAt > $price)
                    <div class="text-xs text-gray-400 line-through dark:text-gray-500">&#8369;{{ number_format($compareAt, 2) }}</div>
                @endif
            </div>

            <div class="rounded-xl bg-orange-50 px-2 py-1 text-xs font-semibold text-market-red border border-orange-100 dark:bg-gray-800 dark:text-red-400 dark:border-orange-900/30">
                {{ $product->shop->name ?? 'Shop' }}
            </div>
        </div>

        <div class="mt-3 flex items-center justify-between gap-2">
            <div class="text-xs text-gray-500 dark:text-gray-400">Stock: {{ (int) $product->stock }}</div>
            <form action="{{ route('cart.store') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}" />
                <button type="submit" class="rounded-xl bg-market-orange px-3 py-2 text-xs font-bold text-white shadow-sm hover:bg-market-red hover:shadow-md hover:scale-105 transition-all duration-200">
                    Add
                </button>
            </form>
        </div>
    </div>
</a>
