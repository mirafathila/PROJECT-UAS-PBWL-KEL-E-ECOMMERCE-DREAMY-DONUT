<?php

use Illuminate\Support\Facades\Route;

// Import Controllers
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\ProductUserController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| PUBLIC AREA
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('home');
})->name('home');

// Auth (Laravel Breeze)
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| AUTHENTICATED AREA (User & Admin)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    
    // Profile Management
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

});

/*
|--------------------------------------------------------------------------
| USER AREA (Pelanggan)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])->group(function () {

    // Katalog Produk
    Route::get('/products', [ProductUserController::class, 'index'])->name('products.index');

    // Keranjang Belanja
    Route::controller(CartController::class)->group(function () {
        Route::get('/cart', 'index')->name('cart.index');
        Route::post('/cart/add/{id}', 'add')->name('cart.add');
        Route::delete('/cart/remove/{id}', 'remove')->name('cart.remove');
    });

    // Checkout & Order
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    
    Route::controller(OrderController::class)->group(function () {
        Route::post('/order/store', 'store')->name('order.store');
        Route::get('/orders', 'history')->name('orders.history');
        Route::get('/orders/{id}', 'show')->name('orders.show');
    });
});

/*
|--------------------------------------------------------------------------
| ADMIN AREA (Manajemen Toko)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin') // URL otomatis jadi /admin/...
    ->name('admin.')   // Nama route otomatis jadi admin....
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Manajemen Produk (CRUD otomatis: index, create, store, show, edit, update, destroy)
        Route::resource('products', ProductController::class);

        // Manajemen Pesanan
        Route::controller(OrderAdminController::class)->group(function () {
            Route::get('/orders', 'index')->name('orders.index');
            Route::get('/orders/{id}', 'show')->name('orders.show');
            Route::post('/orders/{id}/status', 'updateStatus')->name('orders.updateStatus');
            Route::delete('/orders/{id}', 'destroy')->name('orders.destroy'); 
        });

        // Manajemen User
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
    });