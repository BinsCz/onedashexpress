<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $shops = Shop::query()
            ->with('owner')
            ->when($q !== '', fn ($query) => $query->where('name', 'like', "%{$q}%"))
            ->latest('id')
            ->paginate(30)
            ->withQueryString();

        return view('admin.shops.index', compact('shops', 'q'));
    }

    public function show(Shop $shop): View
    {
        $shop->load(['owner', 'products']);

        return view('admin.shops.show', compact('shop'));
    }

    public function update(Request $request, Shop $shop): RedirectResponse
    {
        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $shop->is_active = (bool) $validated['is_active'];
        $shop->approved_at = $shop->approved_at ?? now();
        $shop->save();

        return back()->with('success', 'Shop updated.');
    }
}

