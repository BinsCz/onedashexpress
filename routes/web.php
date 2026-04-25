<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Marketplace
|--------------------------------------------------------------------------
*/

Route::get('/', [App\Http\Controllers\Marketplace\HomeController::class, 'index'])->name('home');

Route::get('/dashboard', App\Http\Controllers\DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/products', [App\Http\Controllers\Marketplace\ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [App\Http\Controllers\Marketplace\ProductController::class, 'show'])->name('products.show');
Route::get('/shops/{shop:slug}', [App\Http\Controllers\Marketplace\ShopController::class, 'show'])->name('shops.show');

/*
|--------------------------------------------------------------------------
| Authenticated Marketplace
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/cart', [App\Http\Controllers\Marketplace\CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [App\Http\Controllers\Marketplace\CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{cartItem}', [App\Http\Controllers\Marketplace\CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [App\Http\Controllers\Marketplace\CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [App\Http\Controllers\Marketplace\CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [App\Http\Controllers\Marketplace\CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders', [App\Http\Controllers\Marketplace\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [App\Http\Controllers\Marketplace\OrderController::class, 'show'])->name('orders.show');

    // 🔥 FIX: tracking route MUST exist for live updates
    Route::get('/orders/{order}/tracking', [App\Http\Controllers\Marketplace\OrderController::class, 'tracking'])
        ->name('orders.tracking');

    // Customer delivery messages
    Route::post('/orders/{order}/deliveries/{delivery}/messages', [
        App\Http\Controllers\Marketplace\DeliveryMessageController::class,
        'store'
    ])->name('orders.delivery-messages.store');

    Route::get('/wishlist', [App\Http\Controllers\Marketplace\WishlistController::class, 'index'])
        ->name('wishlist.index');

    Route::post('/wishlist/{product}', [App\Http\Controllers\Marketplace\WishlistController::class, 'toggle'])
        ->name('wishlist.toggle');

    Route::get('/seller/apply', [App\Http\Controllers\Marketplace\SellerApplicationController::class, 'create'])
        ->name('seller.apply');
    Route::post('/seller/apply', [App\Http\Controllers\Marketplace\SellerApplicationController::class, 'store'])
        ->name('seller.apply.store');
});

/*
|--------------------------------------------------------------------------
| SELLER
|--------------------------------------------------------------------------
*/

Route::prefix('seller')
    ->name('seller.')
    ->middleware(['auth', 'verified', 'role:seller'])
    ->group(function () {

        Route::get('/dashboard', [App\Http\Controllers\Seller\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('products', App\Http\Controllers\Seller\ProductController::class)->except(['show']);

        Route::resource('orders', App\Http\Controllers\Seller\OrderController::class)
            ->only(['index', 'show', 'update']);

        Route::get('/shop/edit', [App\Http\Controllers\Seller\ShopController::class, 'edit'])
            ->name('shop.edit');
        Route::post('/shop', [App\Http\Controllers\Seller\ShopController::class, 'store'])
            ->name('shop.store');
        Route::patch('/shop', [App\Http\Controllers\Seller\ShopController::class, 'update'])
            ->name('shop.update');

        Route::post('/orders/{order}/deliveries/{delivery}/messages', [
            App\Http\Controllers\Seller\DeliveryMessageController::class,
            'store'
        ])->name('orders.delivery-messages.store');
    });

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'verified', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('users', App\Http\Controllers\Admin\UserController::class)
            ->only(['index', 'show', 'update']);

        Route::resource('orders', App\Http\Controllers\Admin\OrderController::class)
            ->only(['index', 'show', 'update']);
    });

/*
|--------------------------------------------------------------------------
| RIDER (IMPORTANT FIX AREA)
|--------------------------------------------------------------------------
*/

Route::prefix('rider')
    ->name('rider.')
    ->middleware(['auth', 'verified', 'role:rider'])
    ->group(function () {

        Route::get('/dashboard', [App\Http\Controllers\Rider\DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/map', [App\Http\Controllers\Rider\OfferController::class, 'map'])
            ->name('map');

        Route::resource('deliveries', App\Http\Controllers\Rider\DeliveryController::class)
            ->only(['index', 'show', 'update']);

        // 🚨 LOCATION UPDATE (LIVE TRACKING CORE)
        Route::post('/deliveries/{delivery}/location', [
            App\Http\Controllers\Rider\DeliveryLocationController::class,
            'update'
        ])->name('deliveries.location.update');

        Route::put('/deliveries/{delivery}/eta', [
            App\Http\Controllers\Rider\DeliveryEtaController::class,
            'update'
        ])->name('deliveries.eta.update');

        Route::post('/deliveries/{delivery}/messages', [
            App\Http\Controllers\Rider\DeliveryMessageController::class,
            'store'
        ])->name('deliveries.messages.store');

        Route::post('/deliveries/{delivery}/issues', [
            App\Http\Controllers\Rider\DeliveryIssueController::class,
            'store'
        ])->name('deliveries.issues.store');

        Route::post('/deliveries/{delivery}/proofs', [
            App\Http\Controllers\Rider\DeliveryProofController::class,
            'store'
        ])->name('deliveries.proofs.store');

        Route::post('/deliveries/{delivery}/accept', [
            App\Http\Controllers\Rider\OfferController::class,
            'accept'
        ])->name('deliveries.accept');

        Route::post('/deliveries/{delivery}/decline', [
            App\Http\Controllers\Rider\OfferController::class,
            'decline'
        ])->name('deliveries.decline');
    });

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';