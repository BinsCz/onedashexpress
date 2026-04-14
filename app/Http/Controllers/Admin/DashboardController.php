<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totals = [
            'users' => User::query()->count(),
            'sellers' => User::query()->where('role', 'seller')->count(),
            'orders' => Order::query()->count(),
            'revenue' => (float) Order::query()->sum('total'),
            'products' => Product::query()->count(),
            'shops' => Shop::query()->count(),
        ];

        $bestSelling = DB::table('order_items')
            ->select('product_id', 'product_name', DB::raw('SUM(quantity) as qty'))
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('qty')
            ->limit(8)
            ->get();

        $recentOrders = Order::query()
            ->with(['customer', 'shop'])
            ->latest('id')
            ->limit(10)
            ->get();

        $daily = Order::query()
            ->whereNotNull('placed_at')
            ->where('placed_at', '>=', now()->subDays(13))
            ->selectRaw('DATE(placed_at) as day, COUNT(*) as orders, SUM(total) as revenue')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        return view('admin.dashboard', compact('totals', 'bestSelling', 'recentOrders', 'daily'));
    }
}

