<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $shop = $request->user()->shop;

        $q = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', '')); // active|inactive|
        $categoryId = $request->query('category_id');
        $categoryId = is_numeric($categoryId) ? (int) $categoryId : null;

        $products = Product::query()
            ->where('shop_id', $shop?->id ?? 0)
            ->with('category')
            ->when($q !== '', fn ($query) => $query->where('name', 'like', '%'.$q.'%'))
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name']);

        return view('seller.products.index', compact('shop', 'products', 'categories', 'q', 'status', 'categoryId'));
    }

    public function create(Request $request): View
    {
        $shop = $request->user()->shop;
        abort_unless($shop, 404);

        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->get();

        return view('seller.products.create', compact('shop', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $shop = $request->user()->shop;
        abort_unless($shop, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_at_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'is_active' => ['nullable', 'boolean'],
            'thumbnail' => ['nullable', 'image', 'max:15360'],
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('products/thumbnails', 'public');
        }

        $product = Product::query()->create([
            'shop_id' => $shop->id,
            'category_id' => $validated['category_id'] ?? null,
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']).'-'.Str::lower(Str::random(6)),
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'compare_at_price' => $validated['compare_at_price'] ?? null,
            'stock' => $validated['stock'],
            'is_active' => (bool) ($validated['is_active'] ?? true),
            'thumbnail_path' => $thumbnailPath,
        ]);

        return redirect()->route('seller.products.edit', $product)->with('success', 'Product created.');
    }

    public function edit(Request $request, Product $product): View
    {
        $shop = $request->user()->shop;
        abort_unless($shop && $product->shop_id === $shop->id, 403);

        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->get();

        return view('seller.products.edit', compact('shop', 'product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $shop = $request->user()->shop;
        abort_unless($shop && $product->shop_id === $shop->id, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_at_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'is_active' => ['nullable', 'boolean'],
            'thumbnail' => ['nullable', 'image', 'max:15360'],
            'remove_thumbnail' => ['nullable', 'boolean'],
        ]);

        if (($validated['remove_thumbnail'] ?? false) && $product->thumbnail_path) {
            Storage::disk('public')->delete($product->thumbnail_path);
            $product->thumbnail_path = null;
        }

        if ($request->hasFile('thumbnail')) {
            $newPath = $request->file('thumbnail')->store('products/thumbnails', 'public');
            if ($product->thumbnail_path) {
                Storage::disk('public')->delete($product->thumbnail_path);
            }
            $product->thumbnail_path = $newPath;
        }

        $product->fill([
            'category_id' => $validated['category_id'] ?? null,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'compare_at_price' => $validated['compare_at_price'] ?? null,
            'stock' => $validated['stock'],
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ])->save();

        return back()->with('success', 'Product updated.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $shop = $request->user()->shop;
        abort_unless($shop && $product->shop_id === $shop->id, 403);

        if ($product->thumbnail_path) {
            Storage::disk('public')->delete($product->thumbnail_path);
        }

        $product->delete();

        return redirect()->route('seller.products.index')->with('success', 'Product deleted.');
    }
}
