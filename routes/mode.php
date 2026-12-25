<?php

use App\Http\Controllers\Employee\ContentCreatorController;
use App\Http\Controllers\ModeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Mode Routes
|--------------------------------------------------------------------------
|
| Routes untuk mode switching system.
| User bisa switch antar: customer, affiliate, dropshipper, employee
|
*/

/*
|--------------------------------------------------------------------------
| Mode Switch Routes
|--------------------------------------------------------------------------
*/

// Switch mode (authenticated users only)
Route::middleware('auth')->group(function () {
    Route::get('/mode/switcher', [ModeController::class, 'switcher'])->name('mode.switcher');
    Route::post('/mode/{mode}', [ModeController::class, 'switch'])->name('mode.switch');
});

/*
|--------------------------------------------------------------------------
| Protected Mode Routes
|--------------------------------------------------------------------------
|
| Routes yang hanya bisa diakses jika user dalam mode tertentu.
| Gunakan middleware 'activeMode:{mode}' untuk proteksi.
|
*/

// Affiliate protected routes
Route::middleware(['auth', 'activeMode:affiliate'])->prefix('affiliate')->group(function () {
    // Dashboard is handled by existing affiliate routes
    // This middleware ensures user must be in 'affiliate' mode
});

// Dropshipper protected routes
Route::middleware(['auth', 'activeMode:dropshipper'])->prefix('dropship')->group(function () {
    // Dashboard is handled by existing dropship routes
    // This middleware ensures user must be in 'dropshipper' mode
});

// Employee protected routes
Route::middleware(['auth', 'activeMode:employee'])->prefix('employee')->name('employee.')->group(function () {
    // For now, employee uses same store routes with special pricing

    // Content Creator
    Route::get('content-creator/join', [ContentCreatorController::class, 'join'])->name('content-creator.join');
    Route::post('content-creator/join', [ContentCreatorController::class, 'store'])->name('content-creator.store');
    Route::get('content-creator', [ContentCreatorController::class, 'dashboard'])->name('content-creator.dashboard');
    Route::post('content-creator/notices/read', [ContentCreatorController::class, 'markNoticesRead'])->name('content-creator.notices.read');
    Route::post('content-creator/posts', [ContentCreatorController::class, 'storePost'])->name('content-creator.posts.store');
    Route::delete('content-creator/posts/{post}', [ContentCreatorController::class, 'destroyPost'])->name('content-creator.posts.destroy');
    Route::post('content-creator/sample-requests', [ContentCreatorController::class, 'storeSampleRequest'])->name('content-creator.sample-requests.store');
    Route::delete('content-creator/sample-requests/{sampleRequest}', [ContentCreatorController::class, 'destroySampleRequest'])->name('content-creator.sample-requests.destroy');
});
