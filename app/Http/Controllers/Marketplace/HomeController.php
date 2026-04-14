<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\FlashSale;
use App\Models\Product;
use App\Models\Shop;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->limit(12)
            ->get();

        $flashSales = FlashSale::query()
            ->where('is_active', true)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->with(['product.shop'])
            ->orderBy('ends_at')
            ->limit(10)
            ->get();

        $featuredProducts = Product::query()
            ->where('is_active', true)
            ->with(['shop', 'activeFlashSale'])
            ->latest('id')
            ->limit(24)
            ->get();

        $popularShops = Shop::query()
            ->where('is_active', true)
            ->withAvg(['reviews' => fn ($q) => $q->where('is_approved', true)], 'rating')
            ->orderByDesc('reviews_avg_rating')
            ->limit(8)
            ->get();

        return view('marketplace.home', compact('categories', 'flashSales', 'featuredProducts', 'popularShops'));
    }
}

