@php($v = $voucher)

<div>
    <label class="text-xs font-semibold text-gray-600">Code</label>
    <input name="code" value="{{ old('code', $v->code ?? '') }}" class="mt-1 w-full rounded-2xl border-gray-200 text-sm uppercase tracking-wider focus:border-market-orange focus:ring-market-orange/20" placeholder="WELCOME10" />
    <x-input-error :messages="$errors->get('code')" class="mt-2" />
</div>

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label class="text-xs font-semibold text-gray-600">Type</label>
        <select name="type" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20">
            <option value="percent" @selected(old('type', $v->type ?? 'percent') === 'percent')>Percent</option>
            <option value="fixed" @selected(old('type', $v->type ?? '') === 'fixed')>Fixed</option>
        </select>
    </div>
    <div>
        <label class="text-xs font-semibold text-gray-600">Value</label>
        <input name="value" type="number" step="0.01" value="{{ old('value', $v->value ?? '') }}" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20" />
        <x-input-error :messages="$errors->get('value')" class="mt-2" />
    </div>
</div>

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label class="text-xs font-semibold text-gray-600">Starts at</label>
        <input name="starts_at" type="datetime-local" value="{{ old('starts_at', optional($v?->starts_at)->format('Y-m-d\\TH:i')) }}" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20" />
    </div>
    <div>
        <label class="text-xs font-semibold text-gray-600">Ends at</label>
        <input name="ends_at" type="datetime-local" value="{{ old('ends_at', optional($v?->ends_at)->format('Y-m-d\\TH:i')) }}" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20" />
    </div>
</div>

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label class="text-xs font-semibold text-gray-600">Min order total</label>
        <input name="min_order_total" type="number" step="0.01" value="{{ old('min_order_total', $v->min_order_total ?? '') }}" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20" />
    </div>
    <div>
        <label class="text-xs font-semibold text-gray-600">Usage limit</label>
        <input name="usage_limit" type="number" value="{{ old('usage_limit', $v->usage_limit ?? '') }}" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20" />
    </div>
</div>

<div class="flex items-center gap-2">
    <input id="is_active" name="is_active" type="checkbox" value="1" class="h-4 w-4 rounded border-gray-300 text-market-orange focus:ring-market-orange/30" @checked(old('is_active', $v->is_active ?? true)) />
    <label for="is_active" class="text-sm font-semibold text-gray-700">Active</label>
</div>

