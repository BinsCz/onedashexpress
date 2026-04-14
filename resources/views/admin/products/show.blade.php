<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="$product->name" subtitle="Product details">
            <x-slot name="actions">
                <a href="{{ route('admin.products.index') }}" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                    Back
                </a>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-flash-messages />

        <x-ui.card>
            <div class="flex items-start gap-4">
                <div class="h-20 w-20 overflow-hidden rounded-2xl bg-gray-100 ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                    @if ($product->thumbnail_path)
                        <img src="{{ asset('storage/'.$product->thumbnail_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover" loading="lazy" />
                    @endif
                </div>

                <div class="min-w-0 flex-1 text-sm space-y-2">
                    <div><span class="text-gray-500 dark:text-gray-400">Shop:</span> <span class="font-semibold">{{ $product->shop->name ?? '' }}</span></div>
                    <div><span class="text-gray-500 dark:text-gray-400">Owner:</span> <span class="font-semibold">{{ $product->shop->owner->email ?? '' }}</span></div>
                    <div><span class="text-gray-500 dark:text-gray-400">Price:</span> <span class="font-semibold">&#8369;{{ number_format((float) $product->price, 2) }}</span></div>
                    <div><span class="text-gray-500 dark:text-gray-400">Stock:</span> <span class="font-semibold">{{ (int) $product->stock }}</span></div>
                </div>
            </div>
        </x-ui.card>

        <x-ui.card>
            <div class="text-sm font-semibold">Activate / Deactivate</div>
            <form method="POST" action="{{ route('admin.products.update', $product) }}" class="mt-4 flex items-center gap-3">
                @csrf
                @method('PUT')
                <input type="hidden" name="is_active" value="0" />
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-gray-300 text-market-orange focus:ring-market-orange/30" @checked($product->is_active) />
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Active</span>
                </label>
                <button class="ml-auto rounded-xl bg-gray-900 px-4 py-3 text-sm font-bold text-white hover:bg-gray-800">Save</button>
            </form>
        </x-ui.card>
    </div>
</x-app-layout>

