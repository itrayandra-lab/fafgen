<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ChooseModeController;
use App\Http\Controllers\Chat\ChatController;

/*
|--------------------------------------------------------------------------
| RayStore Route Definitions
|--------------------------------------------------------------------------
*/

// Language Switcher
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])
    ->where('locale', 'id|en')
    ->name('lang.switch');

// --- SEO: sitemap & ringkasan untuk mesin AI (robots.txt statis di public/) ---
Route::get('/sitemap.xml', [\App\Http\Controllers\SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/llms.txt', [\App\Http\Controllers\SeoController::class, 'llms'])->name('llms');

// --- Raybot (chatbot) -------------------------------------------------
Route::post('/chat/send',   [ChatController::class, 'send'])->middleware('throttle:10,1')->name('chat.send');
Route::get('/chat/history', [ChatController::class, 'history'])->name('chat.history');
Route::post('/chat/reset',  [ChatController::class, 'reset'])->name('chat.reset');

// --- Affiliate Indicator ----------------------------------------------
Route::post('/api/dismiss-affiliate-indicator', function () {
    session(['affiliate_indicator_dismissed' => true]);
    return response()->json(['success' => true]);
})->name('api.dismiss-affiliate-indicator');

// --- Choose Mode (authenticated) ------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/choose-mode', [ChooseModeController::class, 'index'])->name('choose-mode');
    Route::post('/choose-mode', [ChooseModeController::class, 'select'])->name('choose-mode.select');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/front.php';
require __DIR__ . '/shop.php';
require __DIR__ . '/affiliate.php';
require __DIR__ . '/dropship.php';
require __DIR__ . '/admin.php';
require __DIR__ . '/mode.php';
require __DIR__ . '/fafra.php';
