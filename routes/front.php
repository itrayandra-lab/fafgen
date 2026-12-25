<?php

use App\Http\Controllers\Front\ContactController;
use App\Http\Controllers\Front\ProfileController;
use App\Http\Controllers\Front\LinktreeController;
use Illuminate\Support\Facades\Route;

// Root route - redirect to store
Route::get('/', fn() => redirect()->route('shop.index'))->name('home');

// Referral redirect — goes to /katalog (catalog page) with ref param
Route::get('/ref/{code}', fn ($code) => redirect('/katalog?ref=' . $code))->name('referral.redirect');

// --- PANDUAN (tutorial pemakaian) -----------------------------------------
Route::get('/panduan', fn () => view(\App\Services\Fafra\Plan::enabled() ? 'fafra.guide' : 'guide.index'))->name('guide.index');

// --- KEBIJAKAN & INFORMASI ----------------------------------------------------
Route::view('/kebijakan-privasi', 'legal.privacy')->name('legal.privacy');
Route::view('/syarat-ketentuan', 'legal.terms')->name('legal.terms');
Route::view('/kebijakan-pengembalian', 'legal.returns')->name('legal.returns');
Route::view('/pengiriman-pembayaran', 'legal.shipping')->name('legal.shipping');

// --- CONTACT -----------------------------------------------------------------
Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');

// --- PROFILE (authenticated) -------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');
    Route::get('/profil/alamat', [ProfileController::class, 'addresses'])->name('profile.addresses');
    Route::post('/profil/alamat', [ProfileController::class, 'storeAddress'])->name('profile.addresses.store');
    Route::put('/profil/alamat/{id}', [ProfileController::class, 'updateAddress'])->name('profile.addresses.update');
    Route::post('/profil/alamat/{id}/default', [ProfileController::class, 'setDefaultAddress'])->name('profile.addresses.set-default');
    Route::delete('/profil/alamat/{id}', [ProfileController::class, 'deleteAddress'])->name('profile.addresses.delete');

    // Clear checkout session
    Route::post('/checkout/clear-session', function() {
        session()->forget(['checkout_shipping', 'checkout_vouchers']);
        return redirect()->route('checkout.index');
    })->name('checkout.clear-session');
});

// --- PUBLIC LINKTREE ----------------------------------------------------------
Route::get('/l/{slug}', [LinktreeController::class, 'show'])->name('linktree.show');
