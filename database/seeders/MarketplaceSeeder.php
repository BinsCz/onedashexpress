<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\FlashSale;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MarketplaceSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@local.test'],
            ['name' => 'Admin', 'password' => 'password', 'role' => UserRole::Admin]
        );

        $seller = User::query()->firstOrCreate(
            ['email' => 'seller@local.test'],
            ['name' => 'Seller', 'password' => 'password', 'role' => UserRole::Seller]
        );

        $customer = User::query()->firstOrCreate(
            ['email' => 'customer@local.test'],
            ['name' => 'Customer', 'password' => 'password', 'role' => UserRole::Customer]
        );

        User::query()->firstOrCreate(
            ['email' => 'rider@local.test'],
            ['name' => 'Rider', 'password' => 'password', 'role' => UserRole::Rider]
        );

        $categories = collect([
            ['name' => 'Food', 'icon' => 'food', 'sort_order' => 1],
            ['name' => 'Vegetables', 'icon' => 'vegetables', 'sort_order' => 2],
            ['name' => 'Grocery', 'icon' => 'grocery', 'sort_order' => 3],
            ['name' => 'Hardware', 'icon' => 'hardware', 'sort_order' => 4],
            ['name' => 'Household', 'icon' => 'household', 'sort_order' => 5],
            ['name' => 'Electronics', 'icon' => 'electronics', 'sort_order' => 6],
        ])->map(function (array $row) {
            return Category::query()->firstOrCreate(
                ['slug' => Str::slug($row['name'])],
                ['name' => $row['name'], 'icon' => $row['icon'], 'sort_order' => $row['sort_order'], 'is_active' => true]
            );
        });

        $shop = Shop::query()->firstOrCreate(
            ['user_id' => $seller->id],
            [
                'name' => 'Orange Mart',
                'slug' => 'orange-mart',
                'description' => 'Everyday essentials from a trusted local shop.',
                'city' => 'Local City',
                'is_active' => true,
                'approved_at' => now(),
            ]
        );

        $productData = [
            ['name' => 'Premium Rice 5kg', 'price' => 299.00, 'compare_at_price' => 349.00, 'stock' => 120, 'category' => 'Grocery'],
            ['name' => 'Fresh Tomatoes 1kg', 'price' => 89.00, 'compare_at_price' => null, 'stock' => 80, 'category' => 'Vegetables'],
            ['name' => 'Cooking Oil 1L', 'price' => 129.00, 'compare_at_price' => 149.00, 'stock' => 60, 'category' => 'Grocery'],
            ['name' => 'Extension Cord 3m', 'price' => 199.00, 'compare_at_price' => 249.00, 'stock' => 40, 'category' => 'Hardware'],
            ['name' => 'LED Bulb 9W', 'price' => 69.00, 'compare_at_price' => 89.00, 'stock' => 200, 'category' => 'Household'],
            ['name' => 'Bluetooth Earbuds', 'price' => 599.00, 'compare_at_price' => 799.00, 'stock' => 35, 'category' => 'Electronics'],
        ];

        $products = collect($productData)->map(function (array $row) use ($shop, $categories) {
            $category = $categories->firstWhere('name', $row['category']);

            return Product::query()->firstOrCreate(
                ['shop_id' => $shop->id, 'name' => $row['name']],
                [
                    'category_id' => $category?->id,
                    'name' => $row['name'],
                    'slug' => Str::slug($row['name']),
                    'price' => $row['price'],
                    'compare_at_price' => $row['compare_at_price'],
                    'stock' => $row['stock'],
                    'is_active' => true,
                ]
            );
        });

        $flashProduct = $products->first();
        if ($flashProduct) {
            FlashSale::query()->firstOrCreate(
                ['product_id' => $flashProduct->id],
                [
                    'starts_at' => now()->subHour(),
                    'ends_at' => now()->addHours(6),
                    'flash_price' => max(1, (float) $flashProduct->price - 40),
                    'stock_limit' => 30,
                    'sold_count' => 0,
                    'is_active' => true,
                ]
            );
        }

        Voucher::query()->firstOrCreate(
            ['code' => 'WELCOME10'],
            ['type' => 'percent', 'value' => 10, 'is_active' => true, 'used_count' => 0]
        );

        Voucher::query()->firstOrCreate(
            ['code' => 'LOCALSHOP20'],
            ['type' => 'percent', 'value' => 20, 'min_order_total' => 300, 'is_active' => true, 'used_count' => 0]
        );
    }
}
