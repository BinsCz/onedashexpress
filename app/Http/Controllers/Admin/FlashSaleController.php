<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FlashSale;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FlashSaleController extends Controller
{
    public function index(): View
    {
        $flashSales = FlashSale::query()
            ->with('product.shop')
            ->latest('id')
            ->paginate(20);

        return view('admin.flash_sales.index', compact('flashSales'));
    }

    public function create(): View
    {
        $products = Product::query()->with('shop')->where('is_active', true)->latest('id')->limit(200)->get();

        return view('admin.flash_sales.create', compact('products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'flash_price' => ['required', 'numeric', 'min:0'],
            'stock_limit' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        FlashSale::query()->create([
            'product_id' => $validated['product_id'],
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'],
            'flash_price' => $validated['flash_price'],
            'stock_limit' => $validated['stock_limit'],
            'sold_count' => 0,
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        return redirect()->route('admin.flash-sales.index')->with('success', 'Flash sale created.');
    }

    public function edit(FlashSale $flash_sale): View
    {
        $flashSale = $flash_sale->load('product.shop');
        return view('admin.flash_sales.edit', compact('flashSale'));
    }

    public function update(Request $request, FlashSale $flash_sale): RedirectResponse
    {
        $validated = $request->validate([
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'flash_price' => ['required', 'numeric', 'min:0'],
            'stock_limit' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $flash_sale->fill([
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'],
            'flash_price' => $validated['flash_price'],
            'stock_limit' => $validated['stock_limit'],
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ])->save();

        return back()->with('success', 'Flash sale updated.');
    }

    public function destroy(FlashSale $flash_sale): RedirectResponse
    {
        $flash_sale->delete();

        return redirect()->route('admin.flash-sales.index')->with('success', 'Flash sale deleted.');
    }
}

