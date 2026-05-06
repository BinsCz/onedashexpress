<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        $shop = auth()->user()->shop;
        abort_unless($shop, 404);

        $stats = [
            'total_sales' => $shop->orders()->where('status', 'delivered')->sum('total'),
            'total_orders' => $shop->orders()->count(),
            'pending_orders' => $shop->orders()->where('status', 'pending')->count(),
            'total_products' => $shop->products()->count(),
            'low_stock_products' => $shop->products()->where('stock', '<=', 10)->count(),
        ];

        $salesByDay = $shop->orders()
            ->where('status', 'delivered')
            ->where('created_at', '>=', now()->subDays(30))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topProducts = $shop->products()
            ->withCount(['orderItems as total_sold' => fn($q) => $q->select(DB::raw('SUM(quantity)'))])
            ->orderByDesc('total_sold')
            ->limit(10)
            ->get();

        return view('seller.analytics', compact('stats', 'salesByDay', 'topProducts'));
    }
}
