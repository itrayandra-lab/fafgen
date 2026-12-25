<?php

namespace App\Services;

use App\Models\Affiliate\Affiliate;
use App\Models\Affiliate\AffiliateCommission;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Rekap transfer per orang per periode: satu angka untuk ditransfer, bukan ratusan baris komisi.
 * Angka bersih = semua komisi periode itu (non-void) termasuk penyesuaian negatif.
 * Akun internal FAFGEN tidak pernah masuk rekap (tidak ada payout).
 */
class PayoutService
{
    /** @return Collection<int,array<string,mixed>> */
    public static function transfers(string $period): Collection
    {
        $internal = app(AffiliateCommissionService::class)->internalAffiliateId();

        $rows = AffiliateCommission::with('affiliate.user')
            ->where('period', $period)
            ->where('status', '!=', 'void')
            ->when($internal, fn ($q) => $q->where('affiliate_id', '!=', $internal))
            ->get()
            ->groupBy('affiliate_id');

        return $rows->map(function (Collection $group) {
            /** @var Affiliate $a */
            $a = $group->first()->affiliate;
            $pending = (float) $group->where('status', 'pending')->sum('commission_amount');
            $approved = (float) $group->where('status', 'approved')->sum('commission_amount');
            $paid = (float) $group->where('status', 'paid')->sum('commission_amount');
            $net = $pending + $approved + $paid;

            $status = match (true) {
                $pending != 0.0 => 'pending',
                $approved != 0.0 => 'approved',
                default => 'paid',
            };

            return [
                'affiliate'  => $a,
                'name'       => $a?->user?->name ?? '-',
                'tier'       => $a?->tier,
                'bank'       => $a?->bank_name,
                'account'    => $a?->bank_account,
                'holder'     => $a?->account_holder,
                'verified'   => (bool) $a?->is_verified,
                'pending'    => $pending,
                'approved'   => $approved,
                'paid'       => $paid,
                'to_pay'     => $pending + $approved,        // yang masih harus ditransfer
                'net'        => $net,
                'status'     => $status,
                'carry_over' => ($pending + $approved) <= 0 && ($pending + $approved) != 0.0,   // saldo minus: dibawa ke periode berikut
            ];
        })->sortBy('name')->values();
    }

    /** Setujui semua komisi pending orang ini di periode itu. Hanya untuk yang sudah terverifikasi. */
    public static function approve(Affiliate $affiliate, string $period): int
    {
        if (!$affiliate->is_verified) {
            throw new \DomainException('Affiliate belum terverifikasi (KTP dan rekening), belum bisa disetujui.');
        }

        return AffiliateCommission::where('affiliate_id', $affiliate->id)->where('period', $period)
            ->where('status', 'pending')->update(['status' => 'approved']);
    }

    /** Tandai sudah ditransfer: hanya yang sudah disetujui, dan hanya bila totalnya positif. */
    public static function markPaid(Affiliate $affiliate, string $period): int
    {
        return DB::transaction(function () use ($affiliate, $period) {
            $q = AffiliateCommission::where('affiliate_id', $affiliate->id)->where('period', $period)
                ->where('status', 'approved');

            if ((float) (clone $q)->sum('commission_amount') <= 0) {
                throw new \DomainException('Total komisi nol atau minus, tidak ada yang perlu ditransfer. Saldo dibawa ke periode berikutnya.');
            }

            return $q->update(['status' => 'paid', 'paid_at' => now()]);
        });
    }
}
