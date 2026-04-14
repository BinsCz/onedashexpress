@php($c = $category)

<div>
    <label class="text-xs font-semibold text-gray-600">Name</label>
    <input name="name" value="{{ old('name', $c->name ?? '') }}" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20" />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label class="text-xs font-semibold text-gray-600">Icon (key)</label>
        <input name="icon" value="{{ old('icon', $c->icon ?? '') }}" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20" placeholder="food, grocery..." />
    </div>
    <div>
        <label class="text-xs font-semibold text-gray-600">Sort order</label>
        <input name="sort_order" type="number" value="{{ old('sort_order', $c->sort_order ?? 0) }}" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20" />
    </div>
</div>

<div class="flex items-center gap-2">
    <input id="is_active" name="is_active" type="checkbox" value="1" class="h-4 w-4 rounded border-gray-300 text-market-orange focus:ring-market-orange/30" @checked(old('is_active', $c->is_active ?? true)) />
    <label for="is_active" class="text-sm font-semibold text-gray-700">Active</label>
</div>

