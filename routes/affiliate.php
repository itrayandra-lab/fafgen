<?php

use App\Http\Controllers\Affiliate\AffiliateDashboardController;
use App\Http\Controllers\Affiliate\AffiliateRegistrationController;
use App\Http\Controllers\Affiliate\AffiliateReportController;
use App\Http\Controllers\Affiliate\VerificationController;
use App\Http\Controllers\Distributor\DistributorDashboardController;
use App\Http\Controllers\Front\LinktreeEditorController;
use Illuminate\Support\Facades\Route;

// ─── PUBLIC AFFILIATE REGISTRATION ────────────────────────────────────────────
Route::get('/partner/daftar', [AffiliateRegistrationController::class, 'show'])->name('partner.affiliate.register');
Route::get('/partner/daftar/mulai', [AffiliateRegistrationController::class, 'showForm'])->name('partner.affiliate.register.form');
Route::post('/partner/daftar', [AffiliateRegistrationController::class, 'register'])->name('partner.affiliate.register.submit');

// ─── LINK UNDANGAN DISTRIBUTOR ───
// /invite/FAJAR-1234 → calon anggota diarahkan ke halaman daftar atas nama distributor itu
Route::get('/invite/{code}', [AffiliateRegistrationController::class, 'invite'])->name('distributor.invite');

// ─── DISTRIBUTOR DASHBOARD ───────────────────────────────────────────────────
// Hanya di mode distributor: di mode lain (mis. karyawan) fitur ini tidak tersedia, kecuali switch dulu.
Route::middleware(['auth', \App\Http\Middleware\EnsurePartnerActive::class, 'activeMode:distributor'])->group(function () {
    Route::get('/distributor', [DistributorDashboardController::class, 'index'])->name('distributor.dashboard');

    // Sample Request (Distributor)
    Route::get('/distributor/sample-request', [DistributorDashboardController::class, 'showSampleRequest'])->name('distributor.sample-request');
    Route::post('/distributor/sample-request', [DistributorDashboardController::class, 'submitSampleRequest'])->name('distributor.sample-request.submit');
});

// Foto KTP untuk OCR cadangan (n8n): URL bertanda tangan, berlaku 5 menit, dibuat sistem saat OCR berjalan.
Route::get('/affiliate/verifikasi/ocr-image/{affiliate}', [VerificationController::class, 'ocrImage'])
    ->middleware('signed')->name('affiliate.verification.ocr-image');

// PDF laporan lewat tautan bertanda tangan (48 jam) untuk dibagikan lewat WhatsApp
Route::get('/affiliate/report/file/{affiliate}', [AffiliateReportController::class, 'file'])
    ->middleware('signed')->name('affiliate.report.file');

// 1-click join affiliate (untuk akun yang belum jadi affiliate, jadi tanpa penjaga mode)
Route::middleware(['auth', \App\Http\Middleware\EnsurePartnerActive::class])->group(function () {
    Route::post('/partner/join-affiliate', [AffiliateRegistrationController::class, 'joinAffiliate'])->name('partner.join-affiliate');
    Route::post('/partner/join-now', [AffiliateRegistrationController::class, 'joinNow'])->name('partner.join-now');
});

// ─── AFFILIATE DASHBOARD ────────────────────────────────────────────────────
// Hanya di mode affiliate (distributor ikut memakai laporan, sampel, dan linktree yang sama).
Route::middleware(['auth', \App\Http\Middleware\EnsurePartnerActive::class, 'activeMode:affiliate,distributor'])->group(function () {
    Route::get('/affiliate', [AffiliateDashboardController::class, 'index'])->name('affiliate.dashboard');

    // Verification (step-by-step)
    Route::get('/affiliate/verifikasi', [VerificationController::class, 'index'])->name('affiliate.verification');
    Route::post('/affiliate/verifikasi/step', [VerificationController::class, 'saveStep'])->name('affiliate.verification.step');
    Route::post('/affiliate/verifikasi/ocr-ktp', [VerificationController::class, 'ocrKtp'])->name('affiliate.verification.ocr');
    Route::post('/affiliate/verifikasi/telepon/kirim', [VerificationController::class, 'sendPhoneCode'])->name('affiliate.verification.phone.send');
    Route::post('/affiliate/verifikasi/telepon/cek', [VerificationController::class, 'checkPhoneCode'])->name('affiliate.verification.phone.check');
    Route::post('/affiliate/verifikasi/submit', [VerificationController::class, 'submit'])->name('affiliate.verification.submit');

    // Reports
    Route::get('/affiliate/report', [AffiliateReportController::class, 'index'])->name('affiliate.report');
    Route::post('/affiliate/report/generate', [AffiliateReportController::class, 'generate'])->name('affiliate.report.generate');
    Route::post('/affiliate/report/share', [AffiliateReportController::class, 'share'])->name('affiliate.report.share');

    // Sample Request (Affiliate)
    Route::get('/affiliate/sample-request', [AffiliateDashboardController::class, 'showSampleRequest'])->name('affiliate.sample-request');
    Route::post('/affiliate/sample-request', [AffiliateDashboardController::class, 'submitSampleRequest'])->name('affiliate.sample-request.submit');

    // Linktree Editor
    Route::get('/affiliate/linktree', [LinktreeEditorController::class, 'index'])->name('affiliate.linktree');
    Route::post('/affiliate/linktree/settings', [LinktreeEditorController::class, 'updateSettings'])->name('affiliate.linktree.settings');
    Route::post('/affiliate/linktree/add-link', [LinktreeEditorController::class, 'addLink'])->name('affiliate.linktree.add-link');
    Route::delete('/affiliate/linktree/link/{link}', [LinktreeEditorController::class, 'deleteLink'])->name('affiliate.linktree.delete-link');
    Route::post('/affiliate/linktree/link/{link}/toggle', [LinktreeEditorController::class, 'toggleLink'])->name('affiliate.linktree.toggle-link');
});
