<?php

namespace App\Providers;

use App\Models\Shop\Need;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        if (config('fafra.enabled')) {
            $this->useFafraCopy();
        }

        Paginator::useBootstrap();

        // Lazy: jangan query saat boot, supaya artisan (migrate) jalan di database kosong.
        View::composer('*', function ($view) {
            static $needs;
            if ($needs === null) {
                try {
                    $needs = Need::active()->orderBy('name')->get();
                } catch (\Throwable $e) {
                    // Menu navigasi tidak boleh membuat halaman (apalagi halaman error) ikut gagal.
                    $needs = collect();
                }
            }
            $view->with('navNeeds', $needs);
        });
    }

    /** Teks merek FAFGEN menimpa teks bawaan RayStore. */
    private function useFafraCopy(): void
    {
        $copy = [
            'id' => [
                'login_hero_title' => 'Selamat datang di <span class="g">rumah mitra FAFGEN.</span>',
                'login_hero_desc' => 'Satu halaman masuk untuk semua. Setelah masuk, kamu langsung diarahkan sesuai akunmu.',
                'sign_in' => 'Masuk', 'sign_up' => 'Daftar', 'sign_out' => 'Keluar', 'my_orders' => 'Pesanan Saya', 'dashboard' => 'Dasbor',
                'sign_in_account' => 'Masuk ke akunmu', 'sign_in_here' => 'Masuk di sini', 'sign_up_now' => 'Daftar Sekarang',
                'sign_up_affiliate' => 'Daftar sebagai Mitra', 'become_partner' => 'Ingin punya usaha bersama FAFGEN?', 'click_here' => 'Daftar jadi mitra →',
                'register_hero_title' => 'Mulai perjalananmu di <span class="g">FAFGEN</span>.',
                'register_hero_desc' => 'Satu akun untuk belanja dan menjadi mitra. Gratis, tanpa wajib beli.',
                'create_account' => 'Buat Akun FAFGEN',
                'platform_ai' => 'Perawatan wajah Mirani dan peluang usaha dari penjualan produk.',
            ],
            'en' => [
                'login_hero_title' => 'Welcome to the <span class="g">FAFGEN partner home.</span>',
                'login_hero_desc' => 'Sign in to shop, check your rank and work through your daily tasks.',
                'register_hero_title' => 'Start your journey with <span class="g">FAFGEN</span>.',
                'register_hero_desc' => 'One account to shop and become a partner. Free, no purchase required.',
                'create_account' => 'Create Your FAFGEN Account',
                'platform_ai' => 'Mirani skincare and a business built on real product sales.',
            ],
        ];
        $translator = app('translator');
        foreach ($copy as $locale => $lines) {
            $translator->load('*', 'messages', $locale);
            $translator->addLines(collect($lines)->mapWithKeys(fn ($v, $k) => ["messages.{$k}" => $v])->all(), $locale);
        }
    }
}
