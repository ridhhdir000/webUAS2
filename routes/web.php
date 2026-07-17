<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\DriverController;

Route::get('/', function () {
    return view('welcome');
});

// Main dashboard routing that redirects based on role
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isMerchant()) {
        return redirect()->route('merchant.dashboard');
    } elseif ($user->isDriver()) {
        return redirect()->route('driver.dashboard');
    }
    return redirect()->route('customer.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ==========================================
    // CUSTOMER ROUTES
    // ==========================================
    Route::middleware('role:customer')->group(function () {
        Route::get('/customer', [CustomerController::class, 'index'])->name('customer.dashboard');
        Route::get('/customer/restaurant/{restaurant}', [CustomerController::class, 'show'])->name('customer.restaurant.show');
        Route::post('/customer/cart/add', [CustomerController::class, 'addToCart'])->name('customer.cart.add');
        Route::post('/customer/cart/remove', [CustomerController::class, 'removeFromCart'])->name('customer.cart.remove');
        Route::get('/customer/checkout', [CustomerController::class, 'checkout'])->name('customer.checkout');
        Route::post('/customer/order', [CustomerController::class, 'placeOrder'])->name('customer.order.place');
        Route::get('/customer/orders', [CustomerController::class, 'orders'])->name('customer.orders');
        Route::get('/customer/orders/{order}', [CustomerController::class, 'orderShow'])->name('customer.orders.show');
    });

    // ==========================================
    // MERCHANT ROUTES
    // ==========================================
    Route::middleware('role:merchant')->group(function () {
        Route::get('/merchant', [MerchantController::class, 'index'])->name('merchant.dashboard');
        Route::get('/merchant/restaurant/create', [MerchantController::class, 'restaurantCreate'])->name('merchant.restaurant.create');
        Route::post('/merchant/restaurant/store', [MerchantController::class, 'restaurantStore'])->name('merchant.restaurant.store');

        // Menus Management
        Route::get('/merchant/menus', [MerchantController::class, 'menuIndex'])->name('merchant.menus.index');
        Route::get('/merchant/menus/create', [MerchantController::class, 'menuCreate'])->name('merchant.menus.create');
        Route::post('/merchant/menus/store', [MerchantController::class, 'menuStore'])->name('merchant.menus.store');
        Route::get('/merchant/menus/{menu}/edit', [MerchantController::class, 'menuEdit'])->name('merchant.menus.edit');
        Route::put('/merchant/menus/{menu}', [MerchantController::class, 'menuUpdate'])->name('merchant.menus.update');
        Route::delete('/merchant/menus/{menu}', [MerchantController::class, 'menuDestroy'])->name('merchant.menus.destroy');

        // Order Actions
        Route::post('/merchant/orders/{order}/status', [MerchantController::class, 'updateOrderStatus'])->name('merchant.orders.status');
    });

    // ==========================================
    // DRIVER ROUTES
    // ==========================================
    Route::middleware('role:driver')->group(function () {
        Route::get('/driver', [DriverController::class, 'index'])->name('driver.dashboard');
        Route::post('/driver/orders/{order}/claim', [DriverController::class, 'claimOrder'])->name('driver.orders.claim');
        Route::post('/driver/orders/{order}/complete', [DriverController::class, 'completeOrder'])->name('driver.orders.complete');
    });
});

require __DIR__.'/auth.php';
