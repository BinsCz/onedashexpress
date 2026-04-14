<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl text-gray-800 leading-tight">Create Flash Sale</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('admin.flash-sales.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="text-xs font-semibold text-gray-600">Product</label>
                        <select name="product_id" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20">
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }} — {{ $product->shop->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold text-gray-600">Starts at</label>
                            <input name="starts_at" type="datetime-local" value="{{ old('starts_at') }}" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20" />
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-gray-600">Ends at</label>
                            <input name="ends_at" type="datetime-local" value="{{ old('ends_at') }}" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20" />
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold text-gray-600">Flash price</label>
                            <input name="flash_price" type="number" step="0.01" value="{{ old('flash_price') }}" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20" />
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-gray-600">Stock limit</label>
                            <input name="stock_limit" type="number" value="{{ old('stock_limit', 0) }}" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20" />
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <input id="is_active" name="is_active" type="checkbox" value="1" class="h-4 w-4 rounded border-gray-300 text-market-orange focus:ring-market-orange/30" checked />
                        <label for="is_active" class="text-sm font-semibold text-gray-700">Active</label>
                    </div>
                    <button class="w-full rounded-2xl bg-market-orange px-4 py-3 text-sm font-black text-white hover:bg-market-orange/90">Create</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

