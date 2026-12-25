<?php

namespace App\Services\Fafra;

use App\Models\Affiliate\Affiliate;
use App\Models\Fafra\Tier;
use App\Services\AffiliateCommissionService;
use App\Support\CommissionPeriod;
use Illuminate\Support\Collection;

/**
 * Peringkat dan bonus FAFGEN untuk satu periode, dihitung dari pesanan. Tidak menulis apa pun;
 * penyimpanan, penyesuaian, dan pencairan tetap dikerjakan AffiliateCommissionService.
 *
 *  - TP = akumulasi penjualan (HET x qty) pribadi + grup sampai akhir periode, tanpa hangus.
 *  - "direct"   : komisi penjualan lewat tautan (belanja sendiri sudah dipotong di harga)
 *                 ditambah bonus pribadi dari margin setelah target pcs tercapai.
 *  - "override" : bonus grup dari margin (skema rapat) atau selisih peringkat (skema berjenjang).
 */
class NetworkPlan
{
    private array $legs = [];

    /** @return array<int,array> [affiliate_id => sales, group_sales, points, rank, legs, units, group_units] */
    public function stats(CommissionPeriod $period): array
    {
        $members = Affiliate::get(['id', 'parent_id', 'status'])->keyBy('id');
        $own = $this->lines(null, $period->end)->groupBy('aid')
            ->map(fn ($r) => ['sales' => (float) $r->sum('het'), 'units' => (int) $r->sum('units')]);

        $children = [];
        foreach ($members as $id => $m) {
            if ($m->parent_id && $members->has($m->parent_id)) {
                $children[$m->parent_id][] = $id;
            }
        }
        // Dari akar ke daun, lalu dibalik, agar anak selalu dihitung sebelum induknya.
        $order = $members->filter(fn ($m) => ! $m->parent_id || ! $members->has($m->parent_id))->keys()->all();
        for ($i = 0; $i < count($order); $i++) {
            array_push($order, ...($children[$order[$i]] ?? []));
        }

        $tiers = Tier::byLevel();
        $tp = max(1, Plan::int('tp_value'));
        $stats = [];
        foreach (array_reverse($order) as $id) {
            $sales = $group = $own[$id]['sales'] ?? 0.0;
            $units = $own[$id]['units'] ?? 0;
            $groupUnits = 0;
            $legs = [];
            foreach ($children[$id] ?? [] as $child) {
                $group += $stats[$child]['group_sales'];
                $groupUnits += $stats[$child]['units'] + $stats[$child]['group_units'];
                $legs[] = $stats[$child]['best'];
            }
            $points = (int) ($group / $tp);
            $rank = 1;
            if ($members[$id]->status === 'active') {
                $has = fn (int $min) => count(array_filter($legs, fn ($b) => $b >= $min));
                foreach ($tiers as $level => $t) {
                    if ($points >= $t->min_points
                        && (! $t->leg_count || $has((int) $t->leg_level) >= $t->leg_count)
                        && (! $t->leg2_count || $has((int) $t->leg2_level) >= $t->leg2_count)) {
                        $rank = max($rank, $level);
                    }
                }
            }
            $stats[$id] = ['sales' => $sales, 'group_sales' => $group, 'points' => $points, 'rank' => $rank,
                'best' => max([$rank, ...$legs]), 'legs' => $legs, 'units' => $units, 'group_units' => $groupUnits];
        }

        return $stats;
    }

    /** Baris komisi yang seharusnya ada pada periode ini: [kunci => atribut]. */
    public function desired(CommissionPeriod $period, ?int $internal): array
    {
        $stats = $this->stats($period);
        $members = Affiliate::get(['id', 'parent_id', 'status', 'user_id', 'tier'])->keyBy('id');
        $tiers = Tier::byLevel();
        $active = fn (?int $id) => $id && $id !== $internal && $members->has($id) && $members[$id]->status === 'active';

        $sum = [];
        $add = function (int $to, string $type, int $source, float $base, float $amount) use (&$sum) {
            if ($amount <= 0) {
                return;
            }
            $key = "{$to}|{$type}|{$source}";
            $sum[$key] ??= ['affiliate_id' => $to, 'commission_type' => $type, 'source_affiliate_id' => $source, 'order_total' => 0.0, 'commission_amount' => 0.0];
            $sum[$key]['order_total'] += $base;
            $sum[$key]['commission_amount'] += $amount;
        };

        $inPeriod = $this->lines($period->start, $period->end);
        foreach ($inPeriod as $o) {
            $seller = (int) $o->aid;
            if ($active($seller) && (int) $o->buyer !== (int) $members[$seller]->user_id) {
                $add($seller, 'direct', 0, (float) $o->paid, (float) $o->paid * $tiers[$stats[$seller]['rank']]->discount / 100);
            }
        }

        // Distributor (ditetapkan admin) dapat persentase tambahan dari penjualan rekrut langsungnya.
        if ($distributorRate = Plan::int('distributor_rate')) {
            foreach ($inPeriod as $o) {
                $up = $members->get((int) $o->aid)?->parent_id;
                if ($up && $active((int) $up) && $members[$up]->tier === 'distributor') {
                    $add((int) $up, 'override', (int) $o->aid, (float) $o->paid, (float) $o->paid * $distributorRate / 100);
                }
            }
        }

        Plan::isMargin()
            ? $this->marginBonus($period, $stats, $members, $active, $add)
            : $this->rankDifference($inPeriod, $stats, $members, $tiers, $active, $add);

        return array_map(function (array $row) {
            $row['commission_amount'] = round($row['commission_amount'], 2);
            $row['commission_percent'] = $row['order_total'] > 0 ? round($row['commission_amount'] / $row['order_total'] * 100, 2) : 0;

            return $row;
        }, $sum);
    }

    /**
     * Skema rapat: bonus = % margin perusahaan, terbuka setelah akumulasi pcs mencapai target.
     * Pada periode target pertama kali tercapai, pesanan sebelumnya ikut dibonuskan (sekali saja).
     */
    private function marginBonus(CommissionPeriod $period, array $stats, Collection $members, callable $active, callable $add): void
    {
        $all = $this->lines(null, $period->end);
        $before = $all->filter(fn ($o) => $o->paid_at < $period->start->toDateTimeString());
        $unitsBefore = $before->groupBy('aid')->map(fn ($r) => (int) $r->sum('units'));
        $groupBefore = [];
        foreach ($unitsBefore as $id => $units) {
            foreach ($this->uplines((int) $id, $members) as $up) {
                $groupBefore[$up] = ($groupBefore[$up] ?? 0) + $units;
            }
        }
        $current = fn ($o) => $o->paid_at >= $period->start->toDateTimeString();

        $personalRate = Plan::int('bonus_personal_rate');
        $target = Plan::int('bonus_personal_target');
        $groupRate = Plan::int('bonus_group_rate');
        $groupTarget = Plan::int('bonus_group_target');

        foreach ($all as $o) {
            $seller = (int) $o->aid;
            $margin = max(0, (float) $o->paid - (float) $o->cost);
            if ((float) $o->cost <= 0) {
                continue; // harga pabrik belum diisi: margin tidak diketahui
            }
            if ($personalRate && $active($seller) && $stats[$seller]['units'] >= $target
                && ($current($o) || ($unitsBefore[$seller] ?? 0) < $target)) {
                $add($seller, 'direct', 0, $margin, $margin * $personalRate / 100);
            }
            if (! $groupRate) {
                continue;
            }
            foreach ($this->uplines($seller, $members) as $up) {
                if ($active($up) && $stats[$up]['group_units'] >= $groupTarget) {
                    if ($current($o) || ($groupBefore[$up] ?? 0) < $groupTarget) {
                        $add($up, 'override', $seller, $margin, $margin * $groupRate / 100);
                    }
                    break; // hanya upline terdekat, agar total bonus tidak ikut kedalaman jaringan
                }
            }
        }
    }

    /** Skema berjenjang: upline mendapat selisih komisi peringkatnya di atas peringkat di bawahnya. */
    private function rankDifference(Collection $orders, array $stats, Collection $members, Collection $tiers, callable $active, callable $add): void
    {
        foreach ($orders as $o) {
            $seller = (int) $o->aid;
            if (! isset($stats[$seller])) {
                continue;
            }
            $paid = (int) $tiers[$stats[$seller]['rank']]->group_rate;
            foreach ($this->uplines($seller, $members) as $up) {
                if (! $active($up)) {
                    continue;
                }
                $rate = (int) $tiers[$stats[$up]['rank']]->group_rate - $paid;
                if ($rate > 0) {
                    $add($up, 'override', $seller, (float) $o->paid, (float) $o->paid * $rate / 100);
                    $paid += $rate;
                }
            }
        }
    }

    /** @return list<int> */
    private function uplines(int $id, Collection $members): array
    {
        $seen = [$id => true];
        $chain = [];
        $up = $members->get($id)?->parent_id;
        while ($up && ! isset($seen[$up]) && $members->has($up)) {
            $seen[$up] = true;
            $chain[] = (int) $up;
            $up = $members->get($up)->parent_id;
        }

        return $chain;
    }

    /** Satu baris per pesanan lunas: penjualan HET, yang dibayar untuk barang, harga pabrik, pcs. */
    private function lines($start, $end): Collection
    {
        return \DB::table('orders')
            ->join('order_items', 'order_items.order_id', '=', 'orders.id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->whereNotNull('orders.affiliate_id')
            ->where('orders.payment_status', 'paid')
            ->whereNotIn('orders.status', AffiliateCommissionService::EXCLUDED_ORDER_STATUSES)
            ->when($start, fn ($q) => $q->where('orders.paid_at', '>=', $start))
            ->where('orders.paid_at', '<=', $end)
            ->groupBy('orders.id', 'orders.affiliate_id', 'orders.user_id', 'orders.paid_at')
            ->selectRaw('orders.affiliate_id as aid, orders.user_id as buyer, orders.paid_at, '
                .'SUM(COALESCE(order_items.het_price, products.price) * order_items.quantity) as het, '
                .'SUM(order_items.subtotal) as paid, '
                .'SUM(COALESCE(products.cost_price, 0) * order_items.quantity) as cost, '
                .'SUM(order_items.quantity) as units')
            ->get();
    }
}
