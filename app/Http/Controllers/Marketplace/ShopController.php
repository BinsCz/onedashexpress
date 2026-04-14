<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function show(Shop $shop): View
    {
        abort_unless($shop->is_active, 404);

        $shop->loadAvg(['reviews' => fn ($q) => $q->where('is_approved', true)], 'rating');

        $products = $shop->products()
            ->where('is_active', true)
            ->with('activeFlashSale')
            ->latest('id')
            ->paginate(24);

        return view('marketplace.shops.show', compact('shop', 'products'));
    }
}

