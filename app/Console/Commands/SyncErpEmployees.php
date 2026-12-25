<?php
namespace App\Console\Commands;

use App\Services\ErpService;
use Illuminate\Console\Command;

class SyncErpEmployees extends Command
{
    protected $signature = 'erp:sync-employees';
    protected $description = 'Sync employee data from ERP API';

    public function handle(ErpService $erpService)
    {
        if (!$erpService->isEnabled()) {
            $this->warn('ERP integration is disabled. Set ERP_ENABLED=true in .env');
            return;
        }

        $this->info('Syncing employees from ERP...');
        $result = $erpService->syncEmployees();
        $this->info("Done! Synced: {$result['synced']}, Errors: {$result['errors']}, Total from ERP: {$result['total']}");
    }
}
