<?php

namespace App\Services;

use App\Models\Affiliate\Affiliate;
use App\Models\Distributor\Distributor;
use Illuminate\Support\Facades\DB;

/**
 * Kenaikan Affiliate -> Distributor (dan sebaliknya). Hanya dipanggil dari controller admin.
 *
 * Level Basic/Growth/Champion TIDAK diatur di sini: itu otomatis dari penjualan tiap periode
 * (lihat AffiliateCommissionService). Distributor adalah jenjang di atas Champion yang hanya bisa
 * diberikan admin, mis. untuk affiliate yang punya komunitas untuk diajak menjadi affiliate bawahan.
 */
class AffiliateTierService
{
    /**
     * Jadikan affiliate yang sudah ada sebagai Distributor, tanpa membuat akun baru
     * (riwayat penjualan dan komisinya tetap).
     *
     * @throws \DomainException pesan aman ditampilkan ke admin
     */
    public function promoteToDistributor(Affiliate $affiliate): Distributor
    {
        if ($affiliate->tier !== 'affiliate') {
            throw new \DomainException('Hanya affiliate yang bisa dijadikan distributor.');
        }
        if ($affiliate->status !== 'active') {
            throw new \DomainException('Aktifkan akun affiliate ini terlebih dahulu sebelum dijadikan distributor.');
        }

        return DB::transaction(function () use ($affiliate) {
            // Pernah jadi distributor lalu diturunkan: pakai lagi barisnya (kode referral lama tetap sama).
            $distributor = Distributor::where('user_id', $affiliate->user_id)->first();

            if ($distributor) {
                $distributor->update(['status' => Distributor::STATUS_ACTIVE]);
            } else {
                $distributor = Distributor::create([
                    'user_id' => $affiliate->user_id,
                    'referral_code' => Distributor::generateReferralCode($affiliate->user?->name),
                    'channel' => 'external',
                    'status' => Distributor::STATUS_ACTIVE,
                ]);
            }

            // Distributor jenjang tertinggi: tidak punya atasan, tidak punya level penjualan.
            $affiliate->update([
                'tier' => 'distributor',
                'distributor_id' => $distributor->id,
                'parent_id' => null,
                'agent_tier' => null,
                'channel' => $distributor->channel,
                'discount_percent' => Affiliate::TIER_DISCOUNTS['distributor'],
                'commission_rate' => AffiliateRates::distributorDirect(),
            ]);

            return $distributor;
        });
    }

    /**
     * Akun yang tier-nya distributor tetapi belum punya baris distributors (mis. diubah manual di database)
     * dibuatkan datanya, supaya dashboard tidak menolak akses (403).
     */
    public function ensureDistributorRecord(Affiliate $affiliate): Distributor
    {
        $existing = Distributor::where('user_id', $affiliate->user_id)->first();
        if ($existing) {
            return $existing;
        }

        return DB::transaction(function () use ($affiliate) {
            $distributor = Distributor::create([
                'user_id' => $affiliate->user_id,
                'referral_code' => Distributor::generateReferralCode($affiliate->user?->name),
                'channel' => $affiliate->channel ?: 'external',
                'status' => Distributor::STATUS_ACTIVE,
            ]);
            $affiliate->update(['distributor_id' => $distributor->id, 'parent_id' => null]);

            return $distributor;
        });
    }

    /**
     * Turunkan distributor menjadi affiliate biasa di bawah distributor default FAFGEN.
     * Ditolak bila masih punya affiliate bawahan (pindahkan dulu) atau bila ini distributor default.
     *
     * @throws \DomainException
     */
    public function demoteToAffiliate(Affiliate $affiliate): void
    {
        if ($affiliate->tier !== 'distributor') {
            throw new \DomainException('Hanya distributor yang bisa diturunkan menjadi affiliate.');
        }

        $default = Distributor::getDefaultDistributor();
        if ($default && (int) $default->user_id === (int) $affiliate->user_id) {
            throw new \DomainException('Distributor default FAFGEN tidak bisa diturunkan.');
        }

        $team = Affiliate::where('parent_id', $affiliate->id)->count();
        if ($team > 0) {
            throw new \DomainException("Distributor ini masih punya {$team} affiliate bawahan. Pindahkan bawahannya ke distributor lain dulu, baru diturunkan.");
        }

        DB::transaction(function () use ($affiliate, $default) {
            Distributor::where('user_id', $affiliate->user_id)->update(['status' => Distributor::STATUS_INACTIVE]);

            $parent = $default ? Affiliate::where('user_id', $default->user_id)->first() : null;

            $affiliate->update([
                'tier' => 'affiliate',
                'agent_tier' => AffiliateRates::startLevel(),
                'distributor_id' => $default?->id,
                'parent_id' => $parent?->id,
                'channel' => $default?->channel ?? 'raylife',
                'discount_percent' => 0,
                'commission_rate' => AffiliateRates::affiliateRate(AffiliateRates::startLevel()),
            ]);
        });
    }
}
