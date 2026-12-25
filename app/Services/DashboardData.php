<?php

namespace App\Services;

use App\Models\Affiliate\Affiliate;
use App\Models\Affiliate\AffiliateCommission;
use App\Models\Distributor\Distributor;
use App\Models\Ecommerce\Order;
use App\Models\Ecommerce\Product;
use App\Support\CommissionPeriod;

/**
 * Semua angka di dashboard affiliate dan distributor.
 *
 * Rumusnya SAMA dengan tutup buku (AffiliateCommissionService): total penjualan periode (HET x qty, pesanan lunas,
 * tidak batal) -> level -> persen -> komisi. Jadi "estimasi komisi" di layar adalah angka yang akan dibayar bila penjualan
 * tidak berubah sampai tutup buku. Total penjualan inilah yang juga menentukan level; komisi hanya persen dari angka itu.
 */
class DashboardData
{
    public function __construct(private AffiliateCommissionService $commissions)
    {
    }

    /** @return array<string, mixed> */
    public function affiliate(Affiliate $affiliate): array
    {
        $period = CommissionPeriod::current();
        $sales = $this->commissions->salesBreakdown($affiliate, $period);
        $level = AffiliateCommissionService::levelOf($affiliate, $sales['total']);
        $rate = AffiliateRates::affiliateRate($level);
        $locked = (bool) ($affiliate->locked_tier && AffiliateRates::exists($affiliate->locked_tier));

        return [
            'period' => $period,
            'closing_date' => $period->end->copy()->addDay(),
            'sales' => $sales,
            'level' => [
                'key' => $level,
                'name' => AffiliateRates::levelName($level),
                'rate' => $rate,
                'locked' => $locked,
                'note' => $locked ? $affiliate->locked_tier_note : null,
            ],
            'commission' => round($sales['total'] * $rate / 100, 2),
            'commission_from_link' => round($sales['link'] * $rate / 100, 2),
            'commission_from_own' => round($sales['own'] * $rate / 100, 2),
            'tiers' => $this->tierStrip($sales['total'], $level),
            'next' => $locked ? null : $this->nextStep($sales['total'], $level, $rate),
            'history' => $this->history($affiliate->id),
            'orders' => $this->recentOrders($affiliate),
        ];
    }

    /** @return array<string, mixed> */
    public function distributor(Distributor $distributor): array
    {
        $period = CommissionPeriod::current();
        $self = Affiliate::where('user_id', $distributor->user_id)->first();
        $internal = $distributor->isInternal();

        $own = $self ? $this->commissions->salesBreakdown($self, $period) : ['own' => 0.0, 'link' => 0.0, 'total' => 0.0];
        $directRate = AffiliateRates::distributorDirect();
        $direct = round($own['total'] * $directRate / 100, 2);

        $team = $self ? Affiliate::where('parent_id', $self->id)->with('user')->get() : collect();
        $teamSales = $self ? $this->commissions->salesByAffiliate($period, $team->pluck('id')->all()) : [];

        $members = $team->map(function (Affiliate $m) use ($teamSales) {
            $sales = (float) ($teamSales[$m->id] ?? 0);
            $level = AffiliateCommissionService::levelOf($m, $sales);
            $overrideRate = AffiliateRates::overrideRate($level);

            return [
                'id' => $m->id,
                'name' => $m->user?->name ?? 'Tanpa nama',
                'active' => $m->status === 'active',
                'verified' => $m->is_verified,
                'level' => AffiliateRates::levelName($level),
                'sales' => $sales,
                'override_rate' => $overrideRate,
                'override' => round($sales * $overrideRate / 100, 2),
            ];
        })->sortByDesc('sales')->values()->all();

        $overrideTotal = round(array_sum(array_column($members, 'override')), 2);

        return [
            'period' => $period,
            'closing_date' => $period->end->copy()->addDay(),
            'internal' => $internal,
            'own' => $own,
            'direct_rate' => $directRate,
            'direct' => $direct,
            'members' => $members,
            'team_sales' => round(array_sum(array_column($members, 'sales')), 2),
            'override_total' => $overrideTotal,
            'commission' => $internal ? 0.0 : round($direct + $overrideTotal, 2),
            'history' => $self ? $this->history($self->id) : [],
            'orders' => $self ? $this->recentOrders($self) : [],
        ];
    }

    /**
     * Link untuk dibagikan. Link belanja memakai kode referral; link produk dibuat di browser dari pola URL produk;
     * link undangan tim hanya untuk distributor (distributor internal tidak punya).
     */
    public function links(string $code, ?Distributor $inviter = null): array
    {
        return [
            'code' => $code,
            'shop' => route('referral.redirect', $code),
            'product_pattern' => route('product.show', ['slug' => '__SLUG__']) . '?ref=' . urlencode($code),
            'invite' => ($inviter && !$inviter->isInternal()) ? route('distributor.invite', $inviter->referral_code) : null,
        ];
    }

    /** Pilihan produk untuk membuat link produk. */
    public function productsForLinks(): array
    {
        return Product::published()->orderBy('name')->get(['name', 'slug'])
            ->map(fn ($p) => ['name' => $p->name, 'slug' => $p->slug])->all();
    }

    // ───────────────────────── Bagian-bagian ─────────────────────────

    /** Daftar level untuk garis level: mana yang sudah tercapai dan mana level sekarang. */
    private function tierStrip(float $total, string $currentKey): array
    {
        return array_map(fn ($t) => [
            'key' => $t['key'],
            'name' => $t['name'],
            'rate' => $t['rate'],
            'min_sales' => $t['min_sales'],
            'reached' => $total >= $t['min_sales'],
            'current' => $t['key'] === $currentKey,
        ], AffiliateRates::tiers());
    }

    /** Langkah ke level berikutnya, dengan contoh angka yang jelas. Null bila sudah di level tertinggi. */
    private function nextStep(float $total, string $currentKey, float $currentRate): ?array
    {
        $next = AffiliateRates::nextTier($total);
        if (!$next) {
            return null;
        }

        $currentMin = AffiliateRates::find($currentKey)['min_sales'] ?? 0.0;
        $span = max(1.0, $next['min_sales'] - $currentMin);

        return [
            'name' => $next['name'],
            'rate' => $next['rate'],
            'min_sales' => $next['min_sales'],
            'remaining' => max(0.0, $next['min_sales'] - $total),
            'progress' => (int) max(0, min(100, round(($total - $currentMin) / $span * 100))),
            // Contoh: bila penjualan tepat mencapai batas level berikutnya
            'commission_at_limit' => round($next['min_sales'] * $next['rate'] / 100, 2),
            'commission_at_limit_now' => round($next['min_sales'] * $currentRate / 100, 2),
        ];
    }

    /** Komisi yang sudah ditutup per periode beserta statusnya (maksimal 6 periode terakhir). */
    private function history(int $affiliateId): array
    {
        $rows = AffiliateCommission::where('affiliate_id', $affiliateId)
            ->where('status', '!=', 'void')
            ->whereNotNull('period')
            ->get()
            ->groupBy('period')
            ->sortKeysDesc()
            ->take(6);

        $out = [];
        foreach ($rows as $key => $group) {
            [$year, $month] = array_map('intval', explode('-', $key));
            $statuses = $group->pluck('status');

            $out[] = [
                'period' => CommissionPeriod::endingIn($year, $month)->label(),
                'amount' => round((float) $group->sum('commission_amount'), 2),
                'status' => $statuses->contains('pending') ? 'pending' : ($statuses->contains('approved') ? 'approved' : 'paid'),
                'status_label' => match (true) {
                    $statuses->contains('pending') => 'Menunggu persetujuan admin',
                    $statuses->contains('approved') => 'Disetujui, menunggu transfer',
                    default => 'Sudah ditransfer',
                },
            ];
        }

        return $out;
    }

    private function recentOrders(Affiliate $affiliate): array
    {
        return Order::where('affiliate_id', $affiliate->id)->with('user')->latest()->take(8)->get()
            ->map(fn ($o) => [
                'number' => $o->order_number,
                'date' => $o->created_at?->format('d M Y'),
                'total' => (float) $o->total,
                'payment_status' => $o->payment_status,
                'own' => $affiliate->user_id !== null && (int) $o->user_id === (int) $affiliate->user_id,
                'buyer' => $o->user?->name,
            ])->all();
    }
}
