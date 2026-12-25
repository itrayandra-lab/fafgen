<?php

namespace App\Console\Commands;

use App\Services\AffiliateCommissionService;
use App\Support\CommissionPeriod;
use Illuminate\Console\Command;

class ProcessAffiliateCommissionClosing extends Command
{
    protected $signature = 'affiliates:process-closing
                            {--month= : Bulan tempat periode BERAKHIR (periode 26 bulan sebelumnya s/d 25 bulan ini). Bawaan: periode terakhir yang sudah selesai}
                            {--year= : Tahun (bawaan: tahun periode terakhir yang sudah selesai)}';

    protected $description = 'Tutup buku komisi satu periode (26 s/d 25). Aman dijalankan ulang untuk periode yang sama.';

    public function handle(AffiliateCommissionService $service): int
    {
        $period = ($this->option('month') && $this->option('year'))
            ? CommissionPeriod::endingIn((int) $this->option('year'), (int) $this->option('month'))
            : CommissionPeriod::lastEnded();

        if (!$period->isClosed()) {
            $this->error("Periode {$period->label()} belum berakhir. Tutup buku hanya untuk periode yang sudah selesai.");
            return Command::FAILURE;
        }

        $this->info("Tutup buku periode {$period->label()} ({$period->key()})...");
        $r = $service->closePeriod($period);

        $this->table(['Hasil', 'Jumlah'], [
            ['Komisi baru', $r['created']],
            ['Diperbarui (masih pending)', $r['updated']],
            ['Tidak berubah', $r['unchanged']],
            ['Dibatalkan (penjualan jadi 0)', $r['voided']],
            ['Penyesuaian (komisi sudah disetujui/dibayar)', $r['adjustments']],
        ]);

        return Command::SUCCESS;
    }
}
