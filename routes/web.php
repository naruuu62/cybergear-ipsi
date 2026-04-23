<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\ProdukController;  // <-- Tambahkan ini
use Illuminate\Support\Facades\Route;

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// ==================== RUTE AUTENTIKASI ====================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout'); // <-- Tambahkan logout

// ==================== RUTE YANG MEMERLUKAN LOGIN ====================
Route::middleware(['auth'])->group(function () {

    // Keranjang belanja (customer)
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{keranjang}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{keranjang}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/success/{pesanan}', [CheckoutController::class, 'success'])->name('checkout.success');

    // ==================== RUTE ADMIN (KELOLA PRODUK) ====================
    // Group ini hanya bisa diakses oleh user dengan role 'admin'
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('produk', ProdukController::class);
    });
});