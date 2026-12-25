<?php

namespace App\Services\Fafra;

use App\Models\Ecommerce\Product;
use App\Models\Fafra\Tier;
use App\Models\User\User;

/** Harga mitra: HET dipotong komisi peringkatnya, tidak pernah lebih mahal dari harga toko. */
class MemberPrice
{
    public static function for(?User $user, Product $product, float $retail): float
    {
        $rate = self::rate($user);

        return $rate ? min($retail, round((float) $product->price * (100 - $rate) / 100)) : $retail;
    }

    public static function rate(?User $user): int
    {
        if (! Plan::enabled() || ! $user?->isAffiliate()) {
            return 0;
        }

        return (int) Tier::where('level', $user->affiliate->rank_level)->value('discount');
    }
}
