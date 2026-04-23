<?php


use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth'])->group(function () {

    // Tampilkan halaman keranjang belanja
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

    // Tambah produk ke keranjang
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');

    // Update jumlah produk di keranjang
    Route::patch('/cart/{keranjang}', [CartController::class, 'update'])->name('cart.update');

    // Hapus satu produk dari keranjang
    Route::delete('/cart/{keranjang}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Kosongkan seluruh keranjang
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');

    // Lanjut ke checkout (POST dari halaman cart ke OrderController)
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');

    // Proses submit checkout → buat pesanan (POST /checkout)
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Halaman sukses setelah order dibuat (GET /checkout/success/{pesanan})
    Route::get('/checkout/success/{pesanan}', [CheckoutController::class, 'success'])->name('checkout.success');

    //Ulasan
    Route::get('/products/{produkID}/reviews', [ReviewController::class, 'showPage'])->name('reviews.show');
    Route::post('/products/{produkID}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});
