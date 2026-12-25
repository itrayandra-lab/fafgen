<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ═══ Affiliate & Commission Schedules ═══
// Uncomment saat deploy ke production

// Evaluasi & naik/turun tier affiliate setiap hari
Schedule::command('affiliates:recalculate-tiers')->daily();

// Tutup buku komisi setiap tanggal 26 jam 00:00 (setelah periode bulanan tutup di tanggal 25)
Schedule::command('affiliates:process-closing')->monthlyOn(26, '00:00');

// Cek paket yang sedang dikirim; yang sudah sampai ditandai Selesai otomatis
Schedule::command('orders:sync-tracking')->hourly();

// Retry POS sync setiap 5 menit
Schedule::command('pos:retry-sync')->everyFiveMinutes();
