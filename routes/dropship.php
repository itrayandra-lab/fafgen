<?php

use App\Http\Controllers\Dropship\DropshipAuthController;
use App\Http\Controllers\Dropship\DropshipController;
use App\Http\Controllers\Dropship\DropshipPaymentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Dropship Routes
|--------------------------------------------------------------------------
|
| Routes untuk fitur dropshipper dengan prefix /dropship agar tidak bentrok
| Struktur sama seperti affiliate:
| - /dropship/daftar = Landing page (hero, benefits, fitur, CTA)
| - /dropship/daftar/mulai = Form pendaftaran
|
| NOTE: Login menggunakan /login utama (unified login seperti affiliate)
|
*/

// Selama fitur belum dibuka, semua halaman dropship menampilkan "segera hadir" (config/features.php)
Route::middleware('feature:dropship')->group(function () {

// Landing page - /dropship/daftar
Route::get('/dropship/daftar', [DropshipAuthController::class, 'showLanding'])->name('dropship.daftar');

// Form register beautiful - /dropship/daftar/mulai
Route::get('/dropship/daftar/mulai', [DropshipAuthController::class, 'showRegisterFormPage'])->name('dropship.register.form');

// POST form submission ke /dropship/daftar/mulai
Route::post('/dropship/daftar/mulai', [DropshipAuthController::class, 'registerSubmit'])->name('dropship.register.submit');

// Legacy routes - redirect ke new routes (backward compatibility)
Route::get('/dropship/register', function () {
    return redirect()->route('dropship.daftar');
})->name('dropship.register');

Route::post('/dropship/register', [DropshipAuthController::class, 'registerSubmit'])->name('dropship.register.post');

// Auth Routes (Public) - redirect ke /login utama (sama seperti affiliate)
Route::prefix('dropship')->middleware('guest')->group(function () {
    // Redirect dropship login ke /login utama
    Route::get('/login', function () {
        return redirect()->to('/login');
    })->name('dropship.login');

    Route::post('/login', function () {
        return redirect()->to('/login');
    });

    // Google OAuth for dropshipper registration (guest only)
    // Set session flag, redirect ke Google, callback akan redirect ke dropship form
    Route::get('/register/google', function (\Illuminate\Http\Request $request) {
        // Simpan invite code (jika ada) dari query param
        if ($request->filled('invite')) {
            session(['referral_code' => $request->invite]);
        }

        session(['wants_dropshipper_register' => true]);

        return redirect()->route('auth.google');
    })->name('dropship.register.google');
});

// Auth Routes (Protected)
Route::prefix('dropship')->middleware('auth')->group(function () {
    // Upgrade ke dropshipper (untuk user yang sudah login)
    Route::get('/upgrade', [DropshipAuthController::class, 'showUpgradeForm'])->name('dropship.upgrade');
    Route::post('/upgrade', [DropshipAuthController::class, 'upgrade']);

    // Logout dropshipper (pakai logout utama)
    Route::post('/logout', [DropshipAuthController::class, 'logout'])->name('dropship.logout');

    // Halaman kerja dropshipper: hanya di mode dropshipper (di mode lain tidak tersedia, kecuali switch dulu)
    Route::middleware('activeMode:dropshipper')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DropshipController::class, 'dashboard'])->name('dropship.dashboard');

    // Catalog
    Route::get('/catalog', [DropshipController::class, 'catalog'])->name('dropship.catalog');

    // Profile
    Route::get('/profile', [DropshipController::class, 'profile'])->name('dropship.profile');

    // Checkout
    Route::get('/checkout', [DropshipController::class, 'checkoutIndex'])->name('dropship.checkout.index');
    Route::post('/checkout', [DropshipController::class, 'checkoutStore'])->name('dropship.checkout.store');
    Route::get('/checkout/success/{orderNumber}', [DropshipController::class, 'checkoutSuccess'])->name('dropship.checkout.success');

    // Orders
    Route::get('/orders', [DropshipController::class, 'orders'])->name('dropship.orders.index');
    Route::get('/orders/{orderNumber}', [DropshipController::class, 'showOrder'])->name('dropship.orders.show');
    Route::get('/orders/{orderNumber}/pay', [DropshipController::class, 'payWithMidtrans'])->name('dropship.orders.pay');
    });

    // Foto resi (pemilik pesanan atau admin), di luar activeMode agar admin juga bisa membukanya
    Route::get('/orders/{orderNumber}/resi', [DropshipController::class, 'resi'])->name('dropship.orders.resi');

    // Cart (redirect to store cart)
    Route::get('/cart', function () {
        return redirect()->route('cart.index');
    })->name('dropship.cart.index');
});

}); // akhir grup feature:dropship

// Payment Callback (Midtrans Webhook) - tanpa auth karena dari Midtrans
Route::post('/dropship/payment/callback', [DropshipPaymentController::class, 'callback'])->name('dropship.payment.callback');
