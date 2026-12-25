<?php

use App\Http\Controllers\Shop\ShopController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\OrderController;
use App\Http\Controllers\Shop\PaymentController;
use App\Http\Controllers\Shop\ShippingController;
use Illuminate\Support\Facades\Route;

// ─── STOREFRONT ────────────────────────────────────────────────────────────────
Route::prefix('store')->name('shop.')->group(function () {
    Route::get('/', [ShopController::class, 'index'])->name('index');
    Route::get('/katalog', [ShopController::class, 'catalog'])->name('catalog');
    Route::get('/produk/{slug}', [ShopController::class, 'show'])->name('product.show');
    Route::get('/search', [ShopController::class, 'search'])->name('search');
});

// Feed produk pilihan untuk landing Raylife (publik, hanya-baca)
Route::get('/api/produk-pilihan', [\App\Http\Controllers\Shop\CuratedFeedController::class, 'index'])
    ->middleware('throttle:60,1')->name('api.curated-products');

// Legacy aliases
Route::get('/katalog', [ShopController::class, 'catalog'])->name('catalog');
Route::get('/katalog/{slug}', [ShopController::class, 'show'])->name('product.show');
Route::get('/search', [ShopController::class, 'search'])->name('search');

// ─── CART ─────────────────────────────────────────────────────────────────────
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::get('/keranjang/count', [CartController::class, 'count'])->name('cart.count');

Route::middleware('auth')->group(function () {
    Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/keranjang/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::post('/keranjang/{id}/toggle', [CartController::class, 'toggle'])->name('cart.toggle');
    Route::delete('/keranjang/{id}', [CartController::class, 'remove'])->name('cart.remove');
});

// ─── CHECKOUT ─────────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/shipping', [CheckoutController::class, 'processShipping'])->name('checkout.processShipping');
    Route::get('/checkout/payment', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/checkout/apply-voucher', [CheckoutController::class, 'applyVoucher'])->name('checkout.applyVoucher');
    Route::post('/checkout/remove-voucher', [CheckoutController::class, 'removeVoucher'])->name('checkout.removeVoucher');
});

// ─── SHIPPING API ─────────────────────────────────────────────────────────────
Route::middleware('auth')->prefix('api/shipping')->name('shipping.')->group(function () {
    Route::get('/provinces', [ShippingController::class, 'provinces'])->name('provinces');
    Route::get('/cities', [ShippingController::class, 'cities'])->name('cities');
    Route::get('/districts', [ShippingController::class, 'districts'])->name('districts');
    Route::get('/villages', [ShippingController::class, 'villages'])->name('villages');
    Route::post('/cost', [ShippingController::class, 'cost'])->name('cost');
});

// ─── ORDERS (authenticated) ───────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{orderNumber}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/pesanan/success/{orderNumber}', [OrderController::class, 'success'])->name('orders.success');
    Route::get('/pesanan/{orderNumber}/status', [OrderController::class, 'status'])->name('orders.status');
    Route::get('/pesanan/{orderNumber}/lacak', [OrderController::class, 'track'])->name('orders.track');
    Route::get('/pesanan/{orderNumber}/bayar', [PaymentController::class, 'pay'])->name('payment.pay');
    Route::post('/pesanan/{orderNumber}/batalkan', [OrderController::class, 'cancel'])->name('orders.cancel');
});

// ─── MIDTRANS CALLBACK ───────────────────────────────────────────────────────
Route::post('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');

Route::get('/brand/{slug}', [\App\Http\Controllers\Shop\BrandPageController::class, 'show'])->name('brand.show');
