<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $shop = $request->user()->shop;

        $orderQuery = Order::query()->where('shop_id', $shop?->id ?? 0);

        $stats = [
            'orders' => (clone $orderQuery)->count(),
            'revenue' => (clone $orderQuery)->sum('total'),
            'pending' => (clone $orderQuery)->where('status', 'pending')->count(),
            'delivered' => (clone $orderQuery)->where('status', 'delivered')->count(),
        ];

        $daily = (clone $orderQuery)
            ->whereNotNull('placed_at')
            ->where('placed_at', '>=', now()->subDays(13))
            ->selectRaw('DATE(placed_at) as day, COUNT(*) as orders, SUM(total) as revenue')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.shop_id', $shop?->id ?? 0)
            ->select('order_items.product_name', DB::raw('SUM(order_items.quantity) as qty'))
            ->groupBy('order_items.product_name')
            ->orderByDesc('qty')
            ->limit(6)
            ->get();

        $recentOrders = (clone $orderQuery)
            ->with(['customer', 'items'])
            ->latest('id')
            ->limit(10)
            ->get();

        return view('seller.dashboard', compact('shop', 'stats', 'recentOrders', 'daily', 'topProducts'));
    }
}
