<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $products = Product::query()
            ->with(['shop', 'category'])
            ->when($q !== '', fn ($query) => $query->where('name', 'like', "%{$q}%"))
            ->latest('id')
            ->paginate(30)
            ->withQueryString();

        return view('admin.products.index', compact('products', 'q'));
    }

    public function show(Product $product): View
    {
        $product->load(['shop.owner', 'category', 'images', 'activeFlashSale']);

        return view('admin.products.show', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $product->is_active = (bool) $validated['is_active'];
        $product->save();

        return back()->with('success', 'Product updated.');
    }
}

