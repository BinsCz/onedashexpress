<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-black text-xl text-gray-800 leading-tight">Edit Flash Sale</h2>
            <form method="POST" action="{{ route('admin.flash-sales.destroy', $flashSale) }}">
                @csrf
                @method('DELETE')
                <button class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 hover:bg-gray-50">Delete</button>
            </form>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <div class="text-sm font-black">{{ $flashSale->product->name ?? 'Product' }}</div>
                <div class="text-xs text-gray-500">{{ $flashSale->product->shop->name ?? '' }}</div>
                <form method="POST" action="{{ route('admin.flash-sales.update', $flashSale) }}" class="mt-4 space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold text-gray-600">Starts at</label>
                            <input name="starts_at" type="datetime-local" value="{{ old('starts_at', $flashSale->starts_at->format('Y-m-d\\TH:i')) }}" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20" />
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-gray-600">Ends at</label>
                            <input name="ends_at" type="datetime-local" value="{{ old('ends_at', $flashSale->ends_at->format('Y-m-d\\TH:i')) }}" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20" />
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold text-gray-600">Flash price</label>
                            <input name="flash_price" type="number" step="0.01" value="{{ old('flash_price', $flashSale->flash_price) }}" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20" />
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-gray-600">Stock limit</label>
                            <input name="stock_limit" type="number" value="{{ old('stock_limit', $flashSale->stock_limit) }}" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20" />
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <input id="is_active" name="is_active" type="checkbox" value="1" class="h-4 w-4 rounded border-gray-300 text-market-orange focus:ring-market-orange/30" @checked(old('is_active', $flashSale->is_active)) />
                        <label for="is_active" class="text-sm font-semibold text-gray-700">Active</label>
                    </div>
                    <button class="w-full rounded-2xl bg-market-orange px-4 py-3 text-sm font-black text-white hover:bg-market-orange/90">Save</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

