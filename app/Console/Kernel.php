<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Cancel expired orders every hour
        $schedule->command('orders:cancel-expired')
            ->hourly()
            ->withoutOverlapping()
            ->onFailure(function () {
                \Log::error('Failed to cancel expired orders');
            });

        // Pesanan dropship yang tidak dibayar: batalkan dan kembalikan stok
        $schedule->command('dropship:cancel-expired')->hourly()->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
