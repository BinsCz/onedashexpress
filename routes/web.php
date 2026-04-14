<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FlashSaleController as AdminFlashSaleController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\SellerApplicationController as AdminSellerApplicationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VoucherController as AdminVoucherController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Marketplace\CartController;
use App\Http\Controllers\Marketplace\CheckoutController;
use App\Http\Controllers\Marketplace\HomeController;
use App\Http\Controllers\Marketplace\OrderController;
use App\Http\Controllers\Marketplace\ProfileController as MarketplaceProfileController;
use App\Http\Controllers\Marketplace\ProductController;
use App\Http\Controllers\Marketplace\SellerApplicationController;
use App\Http\Controllers\Marketplace\ShopController;
use App\Http\Controllers\Marketplace\WishlistController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Seller\DeliveryMessageController as SellerDeliveryMessageController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Seller\ProductController as SellerProductController;
use App\Http\Controllers\Seller\ShopController as SellerShopController;
use App\Http\Controllers\Rider\DashboardController as RiderDashboardController;
use App\Http\Controllers\Rider\DeliveryController as RiderDeliveryController;
use App\Http\Controllers\Rider\DeliveryEtaController as RiderDeliveryEtaController;
use App\Http\Controllers\Rider\DeliveryIssueController as RiderDeliveryIssueController;
use App\Http\Controllers\Rider\DeliveryLocationController as RiderDeliveryLocationController;
use App\Http\Controllers\Rider\DeliveryMessageController as RiderDeliveryMessageController;
use App\Http\Controllers\Rider\DeliveryProofController as RiderDeliveryProofController;
use App\Http\Controllers\Rider\OfferController as RiderOfferController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');



Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/shops/{shop:slug}', [ShopController::class, 'show'])->name('shops.show');

Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/my/profile', [MarketplaceProfileController::class, 'edit'])->name('market.profile.edit');
    Route::patch('/my/profile', [MarketplaceProfileController::class, 'update'])->name('market.profile.update');

    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/tracking', [OrderController::class, 'tracking'])->name('orders.tracking');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    Route::get('/become-seller', [SellerApplicationController::class, 'create'])->name('seller.apply');
    Route::post('/become-seller', [SellerApplicationController::class, 'store'])->name('seller.apply.store');
});

Route::prefix('seller')
    ->name('seller.')
    ->middleware(['auth', 'verified', 'role:seller'])
    ->group(function () {
        Route::get('/dashboard', [SellerDashboardController::class, 'index'])->name('dashboard');

        Route::get('/shop', [SellerShopController::class, 'edit'])->name('shop.edit');
        Route::post('/shop', [SellerShopController::class, 'store'])->name('shop.store');
        Route::patch('/shop', [SellerShopController::class, 'update'])->name('shop.update');

        Route::resource('products', SellerProductController::class)->except(['show']);
        Route::resource('orders', SellerOrderController::class)->only(['index', 'show', 'update']);
        Route::post('/orders/{order}/deliveries/{delivery}/messages', [SellerDeliveryMessageController::class, 'store'])->name('orders.delivery-messages.store');
    });

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'verified', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('users', AdminUserController::class)->only(['index', 'show', 'update']);
        Route::resource('seller-applications', AdminSellerApplicationController::class)->only(['index', 'show', 'update']);
        Route::resource('categories', AdminCategoryController::class)->except(['show']);
        Route::resource('products', \App\Http\Controllers\Admin\ProductController::class)->only(['index', 'show', 'update']);
        Route::resource('shops', \App\Http\Controllers\Admin\ShopController::class)->only(['index', 'show', 'update']);
        Route::resource('orders', AdminOrderController::class)->only(['index', 'show', 'update']);
        Route::resource('flash-sales', AdminFlashSaleController::class)->except(['show']);
        Route::resource('vouchers', AdminVoucherController::class)->except(['show']);
    });

Route::prefix('rider')
    ->name('rider.')
    ->middleware(['auth', 'verified', 'role:rider'])
    ->group(function () {
        Route::get('/dashboard', [RiderDashboardController::class, 'index'])->name('dashboard');
        Route::get('/map', [RiderOfferController::class, 'map'])->name('map');
        Route::get('/offers', [RiderOfferController::class, 'offers'])->name('offers');
        Route::resource('deliveries', RiderDeliveryController::class)->only(['index', 'show', 'update']);
        Route::post('/deliveries/{delivery}/accept', [RiderOfferController::class, 'accept'])->name('deliveries.accept');
        Route::post('/deliveries/{delivery}/decline', [RiderOfferController::class, 'decline'])->name('deliveries.decline');
        Route::post('/deliveries/{delivery}/messages', [RiderDeliveryMessageController::class, 'store'])->name('deliveries.messages.store');
        Route::put('/deliveries/{delivery}/eta', [RiderDeliveryEtaController::class, 'update'])->name('deliveries.eta.update');
        Route::post('/deliveries/{delivery}/issues', [RiderDeliveryIssueController::class, 'store'])->name('deliveries.issues.store');
        Route::post('/deliveries/{delivery}/proofs', [RiderDeliveryProofController::class, 'store'])->name('deliveries.proofs.store');
        Route::post('/deliveries/{delivery}/location', [RiderDeliveryLocationController::class, 'update'])->name('deliveries.location.update');
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
