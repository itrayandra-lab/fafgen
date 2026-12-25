<?php

namespace App\Services\Fafra;

use App\Models\Fafra\PointRedemption;
use App\Models\User\User;
use App\Services\AffiliateCommissionService;
use Illuminate\Support\Facades\DB;

/** Poin = pcs terjual dari pesanan lunas x poin per pcs, dikurangi penukaran. Pesanan batal otomatis tidak dihitung. */
class Points
{
    public static function balance(User $user): int
    {
        $units = $user->affiliate ? (int) DB::table('orders')->join('order_items', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.affiliate_id', $user->affiliate->id)->where('orders.payment_status', 'paid')
            ->whereNotIn('orders.status', AffiliateCommissionService::EXCLUDED_ORDER_STATUSES)
            ->sum('order_items.quantity') : 0;

        return $units * Plan::int('points_per_unit')
            - (int) PointRedemption::where('user_id', $user->id)->where('status', '!=', 'rejected')->sum('points');
    }
}
