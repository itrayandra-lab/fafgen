<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\GuideBookController;
use App\Http\Controllers\Front\FafraPageController;
use App\Http\Controllers\Admin\PointRewardController;
use App\Http\Controllers\Mitra\RankController;
use App\Http\Controllers\Mitra\TrainingController;
use App\Http\Controllers\Mitra\WorkbookController;
use App\Http\Middleware\EnsureMitra;
use Illuminate\Support\Facades\Route;

Route::controller(FafraPageController::class)->group(function () {
    Route::get('/peluang', 'opportunity')->name('opportunity');
    Route::get('/cari-mitra', 'finder')->name('finder');
    Route::get('/info/{page}', 'info')->whereIn('page', FafraPageController::INFO)->name('info');
    Route::get('/artikel', 'articles')->name('articles.index');
    Route::get('/artikel/{slug}', 'article')->name('articles.show');
    Route::get('/identitas', 'identity')->name('identity');
    Route::get('/promo', 'promo')->name('promo');
    Route::get('/paket', 'bundles')->name('bundles');
    Route::get('/e-katalog', 'catalogue')->name('catalogue');
    Route::get('/gabung', 'join')->name('join');
});

Route::prefix('mitra')->name('fafra.')->middleware(['auth', EnsureMitra::class])->group(function () {
    Route::controller(RankController::class)->group(function () {
        Route::get('/', 'index')->name('rank');
        Route::put('/direktori', 'listing')->name('listing');
        Route::get('/hadiah', 'rewards')->name('rewards');
        Route::post('/hadiah/{reward}', 'redeem')->name('rewards.redeem');
    });

    Route::prefix('pembinaan')->name('training.')->controller(TrainingController::class)->group(function () {
    Route::get('/', 'today')->name('today');
    Route::post('/tugas', 'storeTask')->name('tasks.store');
    Route::patch('/tugas/{task}', 'toggleTask')->name('tasks.toggle');
    Route::delete('/tugas/{task}', 'deleteTask')->name('tasks.destroy');
    Route::get('/prospek', 'prospects')->name('prospects');
    Route::post('/prospek', 'storeProspect')->name('prospects.store');
    Route::patch('/prospek/{prospect}', 'updateProspect')->name('prospects.update');
    Route::delete('/prospek/{prospect}', 'deleteProspect')->name('prospects.destroy');
    Route::get('/catatan', 'notes')->name('notes');
    Route::post('/catatan', 'storeNote')->name('notes.store');
    Route::delete('/catatan/{note}', 'deleteNote')->name('notes.destroy');
    Route::get('/panduan', 'guide')->name('guide');
    Route::post('/panduan', 'ask')->middleware('throttle:10,1')->name('guide.ask');
    });

    Route::prefix('buku-kerja')->name('training.workbook')->controller(WorkbookController::class)->group(function () {
        Route::get('/', 'show');
        Route::put('/', 'save')->name('.save');
    });
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('artikel', ArticleController::class)->only(['index', 'store', 'update', 'destroy'])
        ->names('articles')->parameters(['artikel' => 'article']);
    Route::prefix('panduan')->name('guide.')->controller(GuideBookController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::put('/pengaturan', 'save')->name('save');
        Route::post('/', 'store')->name('store');
        Route::put('/{section}', 'update')->name('update');
        Route::delete('/{section}', 'destroy')->name('destroy');
    });
    Route::prefix('hadiah-poin')->name('point-rewards.')->controller(PointRewardController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::put('/{reward}', 'update')->name('update');
        Route::put('/penukaran/{redemption}', 'decide')->name('decide');
    });
});
