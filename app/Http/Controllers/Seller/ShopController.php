<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function edit(Request $request): View
    {
        $shop = $request->user()->shop;

        return view('seller.shop.edit', compact('shop'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_if($request->user()->shop, 409);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
        ]);

        $shop = Shop::query()->create([
            'user_id' => $request->user()->id,
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']).'-'.Str::lower(Str::random(6)),
            'description' => $validated['description'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'is_active' => true,
        ]);

        return redirect()->route('seller.shop.edit')->with('success', 'Shop created.');
    }

    public function update(Request $request): RedirectResponse
    {
        $shop = $request->user()->shop;
        abort_unless($shop, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'phone' => ['nullable', 'string', 'max:30'],
            'gcash_number' => ['nullable', 'string', 'max:30'],
            'gcash_qr' => ['nullable', 'image', 'max:2048'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
        ]);

        if ($request->hasFile('gcash_qr')) {
            if ($shop->gcash_qr_path) {
                \Storage::disk('public')->delete($shop->gcash_qr_path);
            }
            $validated['gcash_qr_path'] = $request->file('gcash_qr')->store('gcash-qr', 'public');
        }

        $shop->fill($validated);
        $shop->save();

        return back()->with('success', 'Shop updated.');
    }
}

