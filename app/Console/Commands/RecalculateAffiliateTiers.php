<?php

namespace App\Console\Commands;

use App\Models\Affiliate\Affiliate;
use App\Models\Ecommerce\Order;
use App\Services\AffiliateCommissionService;
use App\Services\AffiliateRates;
use App\Support\CommissionPeriod;
use Illuminate\Console\Command;

class RecalculateAffiliateTiers extends Command
{
    protected $signature   = 'affiliates:recalculate-tiers';
    protected $description = 'Perbarui penjualan periode berjalan (26-25) dan level tampilan affiliate. Komisi final dihitung saat tutup buku.';

    public function handle(AffiliateCommissionService $service): void
    {
        $period = CommissionPeriod::current();
        $threeMonthsAgo = now()->subMonthsNoOverflow(3);
        $sales = $service->salesByAffiliate($period);

        $keys = array_column(AffiliateRates::tiers(), 'key');
        $rank = fn (?string $key) => (int) array_search($key ?? AffiliateRates::lowestLevel(), $keys, true);
        $lowest = AffiliateRates::lowestLevel();
        $start = AffiliateRates::startLevel();

        $upgraded = $downgraded = $unchanged = 0;

        // Distributor: hanya perbarui angka penjualan periode berjalan
        Affiliate::where('tier', 'distributor')->get()->each(function (Affiliate $d) use ($sales) {
            $d->update(['monthly_valid_sales' => $sales[$d->id] ?? 0]);
        });

        foreach (Affiliate::where('tier', 'affiliate')->where('status', 'active')->with('user')->get() as $affiliate) {
            $monthSales = $sales[$affiliate->id] ?? 0.0;
            $isLocked = $affiliate->locked_tier && AffiliateRates::exists($affiliate->locked_tier);

            $hasRecentActivity = Order::where('affiliate_id', $affiliate->id)
                ->where('payment_status', 'paid')
                ->where('paid_at', '>=', $threeMonthsAgo)
                ->exists();
            $joinedThisPeriod = $affiliate->created_at && $affiliate->created_at->greaterThanOrEqualTo($period->start);

            if (!$hasRecentActivity && !$joinedThisPeriod && !$isLocked) {
                // Tidak ada penjualan 3 bulan terakhir
                if ($affiliate->agent_tier !== $lowest) {
                    $affiliate->update([
                        'agent_tier' => $lowest,
                        'commission_rate' => AffiliateRates::affiliateRate($lowest),
                        'monthly_valid_sales' => 0,
                    ]);
                    $downgraded++;
                } else {
                    $unchanged++;
                }
                continue;
            }

            // Level yang dikunci admin selalu menang; selain itu level menurut penjualan periode berjalan
            $newTier = AffiliateCommissionService::levelOf($affiliate, $monthSales);
            // Pendaftar baru mulai di level awal sampai periode pertamanya ditutup
            if (!$isLocked && $joinedThisPeriod && $newTier === $lowest) {
                $newTier = $start;
            }

            $old = $affiliate->agent_tier;
            $affiliate->update([
                'agent_tier' => $newTier,
                'commission_rate' => AffiliateRates::affiliateRate($newTier),
                'monthly_valid_sales' => $monthSales,
            ]);

            if ($newTier === $old) {
                $unchanged++;
            } elseif ($rank($newTier) > $rank($old)) {
                $upgraded++;
            } else {
                $downgraded++;
            }
        }

        $this->info("Selesai periode {$period->label()}: naik {$upgraded}, turun {$downgraded}, tetap {$unchanged}.");
    }
}
