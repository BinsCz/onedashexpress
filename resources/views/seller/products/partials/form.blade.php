@php($p = $product)

<div class="space-y-5">
    <div>
        <div class="flex items-start justify-between gap-3">
            <label class="text-xs font-semibold text-gray-600 dark:text-gray-300">Product image</label>
            @if (($p?->thumbnail_path ?? null))
                <label class="inline-flex items-center gap-2 text-xs font-semibold text-gray-600 dark:text-gray-300">
                    <input type="checkbox" name="remove_thumbnail" value="1" class="h-4 w-4 rounded border-gray-300 text-market-orange focus:ring-market-orange/30" />
                    Remove
                </label>
            @endif
        </div>

        <div class="mt-2 flex items-center gap-4">
            <div class="h-20 w-20 overflow-hidden rounded-2xl bg-gray-100 ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                @if (($p?->thumbnail_path ?? null))
                    <img src="{{ asset('storage/'.$p->thumbnail_path) }}" alt="{{ $p->name ?? 'Product image' }}" class="h-full w-full object-cover" />
                @else
                    <div class="grid h-full w-full place-items-center text-xs text-gray-400">No image</div>
                @endif
            </div>

            <div class="flex-1">
                <input name="thumbnail" type="file" accept="image/*" class="block w-full rounded-xl border border-gray-200 bg-white text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-gray-900 file:px-4 file:py-2 file:text-sm file:font-bold file:text-white hover:file:bg-gray-800 dark:border-gray-700 dark:bg-gray-900" />
                <div class="mt-2 text-xs text-gray-500 dark:text-gray-400">PNG/JPG/WebP up to 15MB.</div>
                <x-input-error :messages="$errors->get('thumbnail')" class="mt-2" />
            </div>
        </div>
    </div>

    <div>
        <label class="text-xs font-semibold text-gray-600 dark:text-gray-300">Name</label>
        <input name="name" value="{{ old('name', $p->name ?? '') }}" class="mt-1 w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900" />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <label class="text-xs font-semibold text-gray-600 dark:text-gray-300">Category</label>
        <select name="category_id" class="mt-1 w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900">
            <option value="">—</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $p->category_id ?? null) == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="text-xs font-semibold text-gray-600 dark:text-gray-300">Description</label>
        <textarea name="description" rows="4" class="mt-1 w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900">{{ old('description', $p->description ?? '') }}</textarea>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="text-xs font-semibold text-gray-600 dark:text-gray-300">Price</label>
            <input name="price" type="number" step="0.01" value="{{ old('price', $p->price ?? '') }}" class="mt-1 w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900" />
            <x-input-error :messages="$errors->get('price')" class="mt-2" />
        </div>
        <div>
            <label class="text-xs font-semibold text-gray-600 dark:text-gray-300">Compare at (optional)</label>
            <input name="compare_at_price" type="number" step="0.01" value="{{ old('compare_at_price', $p->compare_at_price ?? '') }}" class="mt-1 w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900" />
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="text-xs font-semibold text-gray-600 dark:text-gray-300">Stock</label>
            <input name="stock" type="number" value="{{ old('stock', $p->stock ?? 0) }}" class="mt-1 w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900" />
            <x-input-error :messages="$errors->get('stock')" class="mt-2" />
        </div>
        <div>
            <label class="text-xs font-semibold text-gray-600 dark:text-gray-300">Status</label>
            <select name="is_active" class="mt-1 w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900">
                <option value="1" @selected(old('is_active', $p->is_active ?? true))>Active</option>
                <option value="0" @selected(! old('is_active', $p->is_active ?? true))>Draft</option>
            </select>
            <div class="mt-2 text-xs text-gray-500 dark:text-gray-400">Draft products are hidden from customers.</div>
        </div>
    </div>
</div>
