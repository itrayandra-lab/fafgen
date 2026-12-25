<?php

namespace App\Services;

use App\Models\Affiliate\Affiliate;
use App\Models\Affiliate\AffiliateCommission;
use App\Models\Ecommerce\Order;
use App\Support\CommissionPeriod;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Satu-satunya tempat perhitungan penjualan dan komisi affiliate.
 *
 * Aturan:
 * - Periode komisi 26 s/d 25 (lihat CommissionPeriod).
 * - Penjualan valid = pesanan lunas yang tidak dibatalkan/kadaluarsa, dihitung HET x qty.
 * - Level (Basic 7% / Growth 10% / Champion 15%) ditentukan dari total penjualan valid satu periode.
 * - Tutup buku selalu menghitung ulang dari pesanan, aman dijalankan berulang:
 *     komisi pending diperbarui, komisi yang sudah approved/paid tidak diubah,
 *     selisihnya dicatat sebagai baris "adjustment" (bisa negatif) pada periode yang sama.
 */
class AffiliateCommissionService
{
    public const EXCLUDED_ORDER_STATUSES = ['cancelled', 'expired'];

    // ───────────────────────── Penjualan & level ─────────────────────────

    /** @return array<int,float> [affiliate_id => penjualan valid (HET x qty)] */
    public function salesByAffiliate(CommissionPeriod $period, ?array $affiliateIds = null): array
    {
        $q = DB::table('orders')
            ->join('order_items', 'order_items.order_id', '=', 'orders.id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->whereNotNull('orders.affiliate_id')
            ->where('orders.payment_status', 'paid')
            ->whereNotIn('orders.status', self::EXCLUDED_ORDER_STATUSES)
            ->whereBetween('orders.paid_at', [$period->start, $period->end])
            ->groupBy('orders.affiliate_id')
            ->selectRaw('orders.affiliate_id as aid, SUM(' . $this->salesExpression() . ') as sales');

        if ($affiliateIds !== null) {
            $q->whereIn('orders.affiliate_id', $affiliateIds);
        }

        return $q->pluck('sales', 'aid')->map(fn ($v) => (float) $v)->all();
    }

    public function salesFor(int $affiliateId, CommissionPeriod $period): float
    {
        return $this->salesByAffiliate($period, [$affiliateId])[$affiliateId] ?? 0.0;
    }

    /** Level menurut penjualan satu periode; ambangnya dari pengaturan admin (lihat AffiliateRates). */
    public static function tierFor(float $sales): string
    {
        return AffiliateRates::levelFor($sales);
    }

    /**
     * Level yang dipakai untuk affiliate ini pada periode ini: level khusus yang dikunci admin bila ada
     * (dan masih ada di daftar level), kalau tidak, level menurut penjualan periode.
     */
    public static function levelOf(Affiliate $affiliate, float $sales): string
    {
        $locked = $affiliate->locked_tier ?? null;

        return ($locked && AffiliateRates::exists($locked)) ? $locked : self::tierFor($sales);
    }

    public static function directRate(Affiliate $affiliate, float $sales): float
    {
        if ($affiliate->tier === 'distributor') {
            return AffiliateRates::distributorDirect();
        }

        return AffiliateRates::affiliateRate(self::levelOf($affiliate, $sales));
    }

    /** Perbarui angka penjualan periode berjalan (hanya untuk tampilan dashboard dan reward). */
    public function syncSnapshot(Affiliate $affiliate): void
    {
        $sales = $this->salesFor($affiliate->id, CommissionPeriod::current());
        if ((float) $affiliate->monthly_valid_sales !== $sales) {
            $affiliate->update(['monthly_valid_sales' => $sales]);
        }
    }

    // ───────────────────────── Tutup buku ─────────────────────────

    /**
     * Hitung dan simpan komisi satu periode. Aman dijalankan berulang.
     *
     * @param  int|null  $onlyAffiliateId  batasi pada satu affiliate (dan override dari timnya)
     * @return array{created:int,updated:int,unchanged:int,voided:int,adjustments:int}
     */
    public function closePeriod(CommissionPeriod $period, ?int $onlyAffiliateId = null): array
    {
        $lock = Cache::lock('affiliate-commission-closing', 120);

        return $lock->block(15, fn () => DB::transaction(fn () => $this->doClose($period, $onlyAffiliateId)));
    }

    /** Ekspresi SQL dasar komisi: HET x qty. HET dibekukan di item pesanan; baris sangat lama memakai harga produk. */
    private function salesExpression(): string
    {
        $het = $this->hasHetColumn() ? 'order_items.het_price, ' : '';

        return "COALESCE({$het}products.price, order_items.product_price) * order_items.quantity";
    }

    private function hasHetColumn(): bool
    {
        return \Illuminate\Support\Facades\Schema::hasColumn('order_items', 'het_price');
    }

    /** ID baris affiliate milik distributor internal FAFGEN, atau null bila tidak ada. */
    public function internalAffiliateId(): ?int
    {
        try {
            $default = \App\Models\Distributor\Distributor::getDefaultDistributor();

            return $default ? Affiliate::where('user_id', $default->user_id)->value('id') : null;
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Rincian penjualan satu periode untuk dashboard: belanja sendiri (cashback) vs penjualan lewat link.
     * Keduanya dihitung dengan dasar yang sama dengan tutup buku (HET x qty, pesanan lunas, tidak batal),
     * dan jumlahnya = total penjualan yang menentukan level.
     *
     * @return array{own: float, link: float, total: float}
     */
    public function salesBreakdown(Affiliate $affiliate, CommissionPeriod $period): array
    {
        $expr = $this->salesExpression();
        $row = DB::table('orders')
            ->join('order_items', 'order_items.order_id', '=', 'orders.id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.affiliate_id', $affiliate->id)
            ->where('orders.payment_status', 'paid')
            ->whereNotIn('orders.status', self::EXCLUDED_ORDER_STATUSES)
            ->whereBetween('orders.paid_at', [$period->start, $period->end])
            ->selectRaw("SUM(CASE WHEN orders.user_id = ? THEN {$expr} ELSE 0 END) as own, SUM({$expr}) as total", [$affiliate->user_id])
            ->first();

        $total = (float) ($row->total ?? 0);
        $own = (float) ($row->own ?? 0);

        return ['own' => $own, 'link' => $total - $own, 'total' => $total];
    }

    /** Peringkat naik langsung; turun paling banyak satu tingkat per tutup buku. */
    private function saveRanks(CommissionPeriod $period): void
    {
        $stats = app(\App\Services\Fafra\NetworkPlan::class)->stats($period);
        foreach (Affiliate::get(['id', 'rank_level']) as $a) {
            $next = max($stats[$a->id]['rank'] ?? 1, $a->rank_level - 1, 1);
            if ($next !== (int) $a->rank_level) {
                Affiliate::whereKey($a->id)->update(['rank_level' => $next]);
            }
        }
    }

    private function key(int $affiliateId, string $type, int $sourceId): string
    {
        return "{$affiliateId}|{$type}|{$sourceId}";
    }

    private function doClose(CommissionPeriod $period, ?int $only): array
    {
        $summary = ['created' => 0, 'updated' => 0, 'unchanged' => 0, 'voided' => 0, 'adjustments' => 0];
        $periodKey = $period->key();
        $touches = fn (int $affiliateId, int $sourceId) => $only === null || $affiliateId === $only || $sourceId === $only;

        // 1) Komisi yang SEHARUSNYA ada, dihitung langsung dari pesanan
        $sales = array_filter($this->salesByAffiliate($period), fn ($s) => $s > 0);
        $affiliates = Affiliate::whereIn('id', array_keys($sales))->get()->keyBy('id');
        $parents = Affiliate::whereIn('id', $affiliates->pluck('parent_id')->filter()->unique())->get()->keyBy('id');

        $fafra = \App\Services\Fafra\Plan::enabled();
        $desired = $fafra ? app(\App\Services\Fafra\NetworkPlan::class)->desired($period, $this->internalAffiliateId()) : [];
        foreach ($fafra ? [] : $sales as $affiliateId => $s) {
            $a = $affiliates[$affiliateId] ?? null;
            if (!$a) {
                continue;
            }
            $rate = self::directRate($a, $s);
            $desired[$this->key($affiliateId, 'direct', 0)] = [
                'affiliate_id' => $affiliateId, 'commission_type' => 'direct', 'source_affiliate_id' => 0,
                'order_total' => $s, 'commission_percent' => $rate, 'commission_amount' => round($s * $rate / 100, 2),
            ];

            $parent = $a->parent_id ? ($parents[$a->parent_id] ?? null) : null;
            if ($a->tier !== 'distributor' && $parent && $parent->tier === 'distributor') {
                $overrideRate = AffiliateRates::overrideRate(self::levelOf($a, $s));
                if ($overrideRate > 0) {
                    $desired[$this->key($parent->id, 'override', $affiliateId)] = [
                        'affiliate_id' => $parent->id, 'commission_type' => 'override', 'source_affiliate_id' => $affiliateId,
                        'order_total' => $s, 'commission_percent' => $overrideRate, 'commission_amount' => round($s * $overrideRate / 100, 2),
                    ];
                }
            }
        }

        // Distributor internal FAFGEN menampung affiliate yang belum punya atasan (untuk pencatatan saja).
        // Ia tidak mendapat payout komisi apa pun, baik langsung maupun override.
        $internal = $this->internalAffiliateId();
        if ($internal !== null) {
            $desired = array_filter($desired, fn ($row) => (int) $row['affiliate_id'] !== $internal);
        }

        if ($fafra) {
            $this->saveRanks($period);
        }

        // 2) Baris yang SUDAH ada untuk periode ini
        $existing = AffiliateCommission::where('period', $periodKey)
            ->whereIn('commission_type', ['direct', 'override'])
            ->where('status', '!=', 'void')
            ->get()
            ->keyBy(fn ($r) => $this->key($r->affiliate_id, $r->commission_type, (int) $r->source_affiliate_id));

        $adjustments = AffiliateCommission::where('period', $periodKey)
            ->where('commission_type', 'adjustment')
            ->where('status', '!=', 'void')
            ->get()
            ->groupBy(fn ($r) => $this->key($r->affiliate_id, 'adjustment', (int) $r->source_affiliate_id));

        // 3) Samakan keduanya
        foreach (array_unique(array_merge(array_keys($desired), $existing->keys()->all())) as $k) {
            $want = $desired[$k] ?? null;
            $row = $existing[$k] ?? null;
            [$affiliateId, $type, $sourceId] = explode('|', $k);
            $affiliateId = (int) $affiliateId;
            $sourceId = (int) $sourceId;

            if (!$touches($affiliateId, $sourceId)) {
                continue;
            }

            if (!$row) {
                AffiliateCommission::create($want + ['order_id' => null, 'period' => $periodKey, 'status' => 'pending']);
                $summary['created']++;
                continue;
            }

            if ($row->status === 'pending') {
                if (!$want) {
                    $row->update(['status' => 'void', 'void_at' => now()]);
                    $summary['voided']++;
                } elseif (abs((float) $row->commission_amount - (float) $want['commission_amount']) > 0.004
                    || abs((float) $row->order_total - (float) $want['order_total']) > 0.004
                    || abs((float) $row->commission_percent - (float) $want['commission_percent']) > 0.004) {
                    $row->update([
                        'order_total' => $want['order_total'],
                        'commission_percent' => $want['commission_percent'],
                        'commission_amount' => $want['commission_amount'],
                    ]);
                    $summary['updated']++;
                } else {
                    $summary['unchanged']++;
                }
                continue;
            }

            // approved / paid: tidak diubah. Selisihnya dicatat sebagai penyesuaian.
            $adjKey = $this->key($affiliateId, 'adjustment', $sourceId);
            $group = $adjustments[$adjKey] ?? collect();
            $settledAdj = (float) $group->whereIn('status', ['approved', 'paid'])->sum('commission_amount');
            $pendingAdj = $group->firstWhere('status', 'pending');
            $remaining = round(($want['commission_amount'] ?? 0) - (float) $row->commission_amount - $settledAdj, 2);

            if (abs($remaining) < 0.01) {
                $pendingAdj?->delete();
                continue;
            }

            $payload = [
                'order_total' => 0,
                'commission_percent' => 0,
                'commission_amount' => $remaining,
                'note' => 'Penyesuaian periode ' . $period->label() . ' (pesanan dibatalkan/refund atau penjualan berubah setelah komisi disetujui)',
            ];
            if ($pendingAdj) {
                $pendingAdj->update($payload);
            } else {
                AffiliateCommission::create($payload + [
                    'affiliate_id' => $affiliateId, 'commission_type' => 'adjustment', 'source_affiliate_id' => $sourceId,
                    'order_id' => null, 'period' => $periodKey, 'status' => 'pending',
                ]);
            }
            $summary['adjustments']++;
        }

        Log::info('Tutup buku komisi', ['period' => $periodKey, 'only' => $only] + $summary);

        return $summary;
    }

    /**
     * Dipanggil saat pesanan dibatalkan / di-refund. Jika periodenya sudah ditutup,
     * komisi affiliate (dan override distributor) dihitung ulang untuk periode itu.
     */
    public function refreshForOrder(Order $order): void
    {
        if (!$order->affiliate_id || !$order->paid_at) {
            return;
        }

        $affiliate = Affiliate::find($order->affiliate_id);
        if ($affiliate) {
            $this->syncSnapshot($affiliate);
        }

        $period = CommissionPeriod::containing($order->paid_at);
        if (!$period->isClosed()) {
            return;
        }
        if (!AffiliateCommission::where('period', $period->key())->exists()) {
            return;
        }

        $this->closePeriod($period, (int) $order->affiliate_id);
    }
}
