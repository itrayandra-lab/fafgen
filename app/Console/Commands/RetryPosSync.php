<?php

namespace App\Console\Commands;

use App\Services\PosService;
use Illuminate\Console\Command;

class RetryPosSync extends Command
{
    protected $signature = 'pos:retry-sync';
    protected $description = 'Retry failed POS synchronizations';

    public function handle(PosService $posService)
    {
        if (!$posService->isEnabled()) {
            $this->warn('POS integration is disabled. Set POS_ENABLED=true in .env');
            return;
        }

        $retried = $posService->retryFailedSyncs();
        $this->info("Done! {$retried} transactions retried.");
    }
}
