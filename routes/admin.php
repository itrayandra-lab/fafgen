<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\SiteIdentityController;
use App\Http\Controllers\Admin\ShippingMethodController;
use App\Http\Controllers\Admin\DropshipAdminController;
use Illuminate\Support\Facades\Route;

// --- ADMIN ROUTES -------------------------------------------------------------
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Notifications
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.mark-read');
    Route::post('notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
    Route::delete('notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // Products
    Route::get('products', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('products/weights', [AdminProductController::class, 'weights'])->name('products.weights');
    Route::post('products/weights', [AdminProductController::class, 'updateWeights'])->name('products.weights.update');
    Route::get('products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('products', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('products/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');
    Route::post('products/{id}/restore', [AdminProductController::class, 'restore'])->name('products.restore');
    Route::post('products/bulk-activate', [AdminProductController::class, 'bulkActivate'])->name('products.bulk-activate');
    Route::post('products/activate-all', [AdminProductController::class, 'activateAll'])->name('products.activate-all');

    // Categories
    Route::get('categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    // Kebutuhan / Needs
    Route::get('needs', [\App\Http\Controllers\Admin\NeedController::class, 'index'])->name('needs.index');
    Route::post('needs', [\App\Http\Controllers\Admin\NeedController::class, 'store'])->name('needs.store');
    Route::put('needs/{need}', [\App\Http\Controllers\Admin\NeedController::class, 'update'])->name('needs.update');
    Route::delete('needs/{need}', [\App\Http\Controllers\Admin\NeedController::class, 'destroy'])->name('needs.destroy');

    // Site Identities (Lokasi Pengiriman)
    Route::get('site-identities', [SiteIdentityController::class, 'index'])->name('site-identities.index');
    Route::get('site-identities/create', [SiteIdentityController::class, 'create'])->name('site-identities.create');
    Route::post('site-identities', [SiteIdentityController::class, 'store'])->name('site-identities.store');
    Route::get('site-identities/{siteIdentity}/edit', [SiteIdentityController::class, 'edit'])->name('site-identities.edit');
    Route::put('site-identities/{siteIdentity}', [SiteIdentityController::class, 'update'])->name('site-identities.update');
    Route::delete('site-identities/{siteIdentity}', [SiteIdentityController::class, 'destroy'])->name('site-identities.destroy');
    Route::post('site-identities/{siteIdentity}/set-default', [SiteIdentityController::class, 'setDefault'])->name('site-identities.set-default');

    // Shipping Methods
    Route::get('shipping-methods', [ShippingMethodController::class, 'index'])->name('shipping-methods.index');
    Route::post('shipping-methods', [ShippingMethodController::class, 'store'])->name('shipping-methods.store');
    Route::post('shipping-methods/sync', [ShippingMethodController::class, 'sync'])->name('shipping-methods.sync');
    Route::post('shipping-methods/{shippingMethod}/toggle', [ShippingMethodController::class, 'toggle'])->name('shipping-methods.toggle');
    Route::post('shipping-methods/{shippingMethod}', [ShippingMethodController::class, 'update'])->name('shipping-methods.update');
    Route::delete('shipping-methods/{shippingMethod}', [ShippingMethodController::class, 'destroy'])->name('shipping-methods.destroy');

    // Brands
    Route::get('brands', [\App\Http\Controllers\Admin\BrandController::class, 'index'])->name('brands.index');
    Route::post('brands', [\App\Http\Controllers\Admin\BrandController::class, 'store'])->name('brands.store');
    Route::put('brands/{brand}', [\App\Http\Controllers\Admin\BrandController::class, 'update'])->name('brands.update');

    // Brands API (AJAX)
    Route::post('api/brands', [\App\Http\Controllers\Admin\BrandController::class, 'apiStore'])->name('brands.api.store');
    Route::post('api/brands/{brand}/image', [\App\Http\Controllers\Admin\BrandController::class, 'apiUpdateImage'])->name('brands.api.image');

    // Orders
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::put('orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
    Route::put('orders/{order}/shipping', [AdminOrderController::class, 'updateShipping'])->name('orders.updateShipping');

    // Users
    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::put('users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::post('users/create-admin', [AdminUserController::class, 'createAdmin'])->name('users.create-admin');

    // Contact Messages
    Route::get('contacts', [AdminContactController::class, 'index'])->name('contacts.index');
    Route::get('contacts/{contact}', [AdminContactController::class, 'show'])->name('contacts.show');
    Route::delete('contacts/{contact}', [AdminContactController::class, 'destroy'])->name('contacts.destroy');

    // Vouchers
    Route::resource('vouchers', \App\Http\Controllers\Admin\VoucherController::class);

    // Sliders
    Route::get('sliders', [\App\Http\Controllers\Admin\SliderController::class, 'index'])->name('sliders.index');
    Route::post('sliders', [\App\Http\Controllers\Admin\SliderController::class, 'store'])->name('sliders.store');
    Route::put('sliders/{slider}', [\App\Http\Controllers\Admin\SliderController::class, 'update'])->name('sliders.update');
    Route::delete('sliders/{slider}', [\App\Http\Controllers\Admin\SliderController::class, 'destroy'])->name('sliders.destroy');

    // Affiliates
    Route::resource('affiliates', \App\Http\Controllers\Admin\AffiliateController::class);
    Route::post('affiliates/{affiliate}/deactivate', [\App\Http\Controllers\Admin\AffiliateController::class, 'deactivate'])->name('affiliates.deactivate');
    Route::post('affiliates/{affiliate}/reactivate', [\App\Http\Controllers\Admin\AffiliateController::class, 'reactivate'])->name('affiliates.reactivate');
    Route::post('affiliates/{affiliate}/invite', [\App\Http\Controllers\Admin\AffiliateController::class, 'generateInviteLink'])->name('affiliates.invite');
    Route::post('affiliates/{affiliate}/lock-tier', [\App\Http\Controllers\Admin\AffiliateController::class, 'lockTier'])->name('affiliates.lock-tier');
    Route::post('affiliates/{affiliate}/unlock-tier', [\App\Http\Controllers\Admin\AffiliateController::class, 'unlockTier'])->name('affiliates.unlock-tier');
    Route::post('affiliates/{affiliate}/promote', [\App\Http\Controllers\Admin\AffiliateController::class, 'promote'])->name('affiliates.promote');
    Route::post('affiliates/{affiliate}/demote', [\App\Http\Controllers\Admin\AffiliateController::class, 'demote'])->name('affiliates.demote');
    Route::post('affiliates/{affiliate}/evaluate-tier', [\App\Http\Controllers\Admin\AffiliateController::class, 'evaluateTier'])->name('affiliates.evaluate-tier');

    // Affiliate/Distributor Settings
    Route::get('commission-settings', [\App\Http\Controllers\Admin\AffiliateSettingsController::class, 'index'])->name('commission-settings');
    Route::post('commission-settings', [\App\Http\Controllers\Admin\AffiliateSettingsController::class, 'update'])->name('commission-settings.update');

    // Verification Review
    Route::get('verification', [\App\Http\Controllers\Admin\VerificationController::class, 'index'])->name('verification.index');
    Route::get('verification/{affiliate}', [\App\Http\Controllers\Admin\VerificationController::class, 'show'])->name('verification.show');
    Route::get('verification/{affiliate}/foto/{type}', [\App\Http\Controllers\Admin\VerificationController::class, 'photo'])->where('type', 'ktp|selfie')->name('verification.photo');
    Route::post('verification/{affiliate}/approve', [\App\Http\Controllers\Admin\VerificationController::class, 'approve'])->name('verification.approve');
    Route::post('verification/{affiliate}/reject', [\App\Http\Controllers\Admin\VerificationController::class, 'reject'])->name('verification.reject');
    Route::post('verification/bulk-approve', [\App\Http\Controllers\Admin\VerificationController::class, 'bulkApprove'])->name('verification.bulk-approve');

    // Distributors
    Route::get('distributors', [\App\Http\Controllers\Admin\DistributorController::class, 'index'])->name('distributors.index');
    Route::get('distributors/create', [\App\Http\Controllers\Admin\DistributorController::class, 'create'])->name('distributors.create');
    Route::post('distributors', [\App\Http\Controllers\Admin\DistributorController::class, 'store'])->name('distributors.store');
    Route::get('distributors/{distributor}', [\App\Http\Controllers\Admin\DistributorController::class, 'show'])->name('distributors.show');
    Route::get('distributors/{distributor}/edit', [\App\Http\Controllers\Admin\DistributorController::class, 'edit'])->name('distributors.edit');
    Route::put('distributors/{distributor}', [\App\Http\Controllers\Admin\DistributorController::class, 'update'])->name('distributors.update');

    // Promo Management
    Route::get('promo', [\App\Http\Controllers\Admin\PromoController::class, 'index'])->name('promo.index');
    Route::post('promo/set', [\App\Http\Controllers\Admin\PromoController::class, 'setPromo'])->name('promo.set');
    Route::post('promo/bulk', [\App\Http\Controllers\Admin\PromoController::class, 'bulkSetPromo'])->name('promo.bulk');
    Route::post('promo/{product}/remove', [\App\Http\Controllers\Admin\PromoController::class, 'removePromo'])->name('promo.remove');
    Route::post('promo/clear', [\App\Http\Controllers\Admin\PromoController::class, 'clearAll'])->name('promo.clear');

    // Employees — manual add DISABLED (all data from ERP on first login)
    Route::get('employees', [\App\Http\Controllers\Admin\EmployeeController::class, 'index'])->name('employees.index');
    Route::post('employees/sync-erp', [\App\Http\Controllers\Admin\EmployeeController::class, 'syncFromErp'])->name('employees.sync-erp');
    Route::post('employees/limit', [\App\Http\Controllers\Admin\EmployeeController::class, 'updateLimit'])->name('employees.limit');
    Route::post('employees/{employeeProfile}/reset-password', [\App\Http\Controllers\Admin\EmployeeController::class, 'resetPassword'])->name('employees.reset-password');
    Route::post('employees/{employeeProfile}/toggle', [\App\Http\Controllers\Admin\EmployeeController::class, 'toggle'])->name('employees.toggle');

    // Content Creator Management
    Route::get('content-creators', [\App\Http\Controllers\Admin\ContentCreatorController::class, 'index'])->name('content-creators.index');
    Route::get('content-creators/prizes', [\App\Http\Controllers\Admin\ContentCreatorController::class, 'prizes'])->name('content-creators.prizes.index');
    Route::post('content-creators/prizes', [\App\Http\Controllers\Admin\ContentCreatorController::class, 'storePrize'])->name('content-creators.prizes.store');
    Route::delete('content-creators/prizes/{prize}', [\App\Http\Controllers\Admin\ContentCreatorController::class, 'destroyPrize'])->name('content-creators.prizes.destroy');
    Route::get('content-creators/sample-requests', [\App\Http\Controllers\Admin\ContentCreatorController::class, 'sampleRequestsIndex'])->name('content-creators.sample-requests.index');
    Route::get('content-creators/{contentCreator}', [\App\Http\Controllers\Admin\ContentCreatorController::class, 'show'])->name('content-creators.show');
    Route::post('content-creators/{contentCreator}/toggle', [\App\Http\Controllers\Admin\ContentCreatorController::class, 'toggleStatus'])->name('content-creators.toggle');
    Route::post('content-creators/sample-requests/{sampleRequest}/approve', [\App\Http\Controllers\Admin\ContentCreatorController::class, 'approveSample'])->name('content-creators.sample-requests.approve');
    Route::post('content-creators/sample-requests/{sampleRequest}/reject', [\App\Http\Controllers\Admin\ContentCreatorController::class, 'rejectSample'])->name('content-creators.sample-requests.reject');
    Route::post('content-creators/sample-requests/{sampleRequest}/ship', [\App\Http\Controllers\Admin\ContentCreatorController::class, 'shipSample'])->name('content-creators.sample-requests.ship');

    // Payout
    Route::get('payout', [\App\Http\Controllers\Admin\PayoutController::class, 'index'])->name('payout.index');
    Route::get('payout/transfer', [\App\Http\Controllers\Admin\PayoutController::class, 'transfers'])->name('payout.transfers');
    Route::get('payout/transfer/export', [\App\Http\Controllers\Admin\PayoutController::class, 'exportTransfers'])->name('payout.transfers.export');
    Route::get('orders/{order}/track', [\App\Http\Controllers\Admin\OrderController::class, 'track'])->name('orders.track');
    Route::post('payout/transfer/{affiliate}/approve', [\App\Http\Controllers\Admin\PayoutController::class, 'approveTransfer'])->name('payout.transfers.approve');
    Route::post('payout/transfer/{affiliate}/paid', [\App\Http\Controllers\Admin\PayoutController::class, 'payTransfer'])->name('payout.transfers.paid');
    Route::post('payout/{commission}/approve', [\App\Http\Controllers\Admin\PayoutController::class, 'approveCommission'])->name('payout.approve');
    Route::post('payout/{commission}/paid', [\App\Http\Controllers\Admin\PayoutController::class, 'markPaid'])->name('payout.paid');
    Route::post('payout/bulk-approve', [\App\Http\Controllers\Admin\PayoutController::class, 'bulkApprove'])->name('payout.bulk-approve');
    Route::get('payout/export', [\App\Http\Controllers\Admin\PayoutController::class, 'export'])->name('payout.export');
    Route::get('payout/export-pdf', [\App\Http\Controllers\Admin\PayoutController::class, 'exportPdf'])->name('payout.export-pdf');

    // Rewards
    Route::get('rewards', [\App\Http\Controllers\Admin\RewardController::class, 'index'])->name('rewards.index');
    Route::post('rewards/rules', [\App\Http\Controllers\Admin\RewardController::class, 'storeRule'])->name('rewards.store-rule');
    Route::post('rewards/process', [\App\Http\Controllers\Admin\RewardController::class, 'processMonthly'])->name('rewards.process');
    Route::post('rewards/{rewardLedger}/approve', [\App\Http\Controllers\Admin\RewardController::class, 'approveReward'])->name('rewards.approve');

    // Commission Closing
    Route::post('commission/process-closing', function (\Illuminate\Http\Request $request) {
        $period = ($request->filled('month') && $request->filled('year'))
            ? \App\Support\CommissionPeriod::endingIn((int) $request->input('year'), (int) $request->input('month'))
            : \App\Support\CommissionPeriod::lastEnded();

        if (!$period->isClosed()) {
            return back()->with('error', "Periode {$period->label()} belum berakhir. Tutup buku hanya untuk periode yang sudah selesai.");
        }

        $r = app(\App\Services\AffiliateCommissionService::class)->closePeriod($period);

        return back()->with('success', "Tutup buku periode {$period->label()} selesai: {$r['created']} komisi baru, {$r['updated']} diperbarui, {$r['adjustments']} penyesuaian, {$r['voided']} dibatalkan, {$r['unchanged']} tidak berubah.");
    })->name('commission.process-closing');

    // Sample Requests
    Route::get('sample-requests', [\App\Http\Controllers\Admin\SampleRequestController::class, 'index'])->name('sample-requests.index');
    Route::post('sample-requests/{sampleRequest}/approve', [\App\Http\Controllers\Admin\SampleRequestController::class, 'approve'])->name('sample-requests.approve');
    Route::post('sample-requests/{sampleRequest}/reject', [\App\Http\Controllers\Admin\SampleRequestController::class, 'reject'])->name('sample-requests.reject');

    // Settings - Site
    Route::get('settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
    Route::post('settings/upload-image', [\App\Http\Controllers\Admin\SettingController::class, 'uploadImage'])->name('settings.upload-image');
    Route::post('settings/delete-image', [\App\Http\Controllers\Admin\SettingController::class, 'deleteImage'])->name('settings.delete-image');
    Route::post('settings/custom-links', [\App\Http\Controllers\Admin\SettingController::class, 'saveCustomLinks'])->name('settings.custom-links');
    Route::post('settings/nav-visibility', [\App\Http\Controllers\Admin\SettingController::class, 'saveNavVisibility'])->name('settings.nav-visibility');
    Route::post('settings/toggle-midtrans', [\App\Http\Controllers\Admin\SettingController::class, 'toggleMidtrans'])->name('settings.toggle-midtrans');

    // Settings - Tiering
    Route::get('raybot-knowledge', [\App\Http\Controllers\Admin\RaybotKnowledgeController::class, 'index'])->name('raybot-knowledge.index');
    Route::post('raybot-knowledge', [\App\Http\Controllers\Admin\RaybotKnowledgeController::class, 'update'])->name('raybot-knowledge.update');
    Route::post('raybot-knowledge/reset', [\App\Http\Controllers\Admin\RaybotKnowledgeController::class, 'reset'])->name('raybot-knowledge.reset');
    Route::get('peringkat', [\App\Http\Controllers\Admin\RankController::class, 'index'])->name('ranks.index');
    Route::put('peringkat', [\App\Http\Controllers\Admin\RankController::class, 'update'])->name('ranks.update');
    Route::get('tiering-settings', [\App\Http\Controllers\Admin\AffiliateSettingsController::class, 'index'])->name('tiering-settings.index');
    Route::post('tiering-settings', [\App\Http\Controllers\Admin\AffiliateSettingsController::class, 'update'])->name('tiering-settings.update');

    // --- DROPSHIP MANAGEMENT ----------------------------------------------

    Route::middleware('feature:dropship')->group(function () {

    // Dropshippers
    Route::get('dropshippers', [DropshipAdminController::class, 'dropshippers'])->name('dropshippers.index');
    Route::get('dropshippers/{id}', [DropshipAdminController::class, 'showDropshipper'])->name('dropshippers.show');
    Route::post('dropshippers/{id}/approve', [DropshipAdminController::class, 'approveDropshipper'])->name('dropshippers.approve');
    Route::post('dropshippers/{id}/suspend', [DropshipAdminController::class, 'suspendDropshipper'])->name('dropshippers.suspend');

    // Dropship Orders
    Route::get('dropship-orders', [DropshipAdminController::class, 'orders'])->name('dropship.orders.index');
    Route::get('dropship-orders/{id}', [DropshipAdminController::class, 'showOrder'])->name('dropship.orders.show');
    Route::get('dropship-orders/{id}/download-resi', [DropshipAdminController::class, 'downloadResi'])->name('dropship.orders.downloadResi');
    Route::post('dropship-orders/{id}/confirm-payment', [DropshipAdminController::class, 'confirmPayment'])->name('dropship.orders.confirmPayment');
    Route::post('dropship-orders/{id}/update-shipping', [DropshipAdminController::class, 'updateShipping'])->name('dropship.orders.updateShipping');
    Route::post('dropship-orders/{id}/mark-delivered', [DropshipAdminController::class, 'markDelivered'])->name('dropship.orders.markDelivered');
    Route::post('dropship-orders/{id}/cancel', [DropshipAdminController::class, 'cancelOrder'])->name('dropship.orders.cancel');
    }); // akhir grup feature:dropship
});
