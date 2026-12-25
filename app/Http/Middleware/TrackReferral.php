<?php

namespace App\Http\Middleware;

use App\Models\Affiliate\Affiliate;
use App\Models\Distributor\Distributor;
use Closure;
use Illuminate\Http\Request;

/**
 * Mencatat siapa yang mengajak pembeli (link `?ref=KODE`), untuk atribusi komisi.
 *
 * - Klik link: sesi + cookie 30 hari. Link terakhir yang diklik yang dipakai (last click).
 * - Cookie dibaca lagi saat sesi baru (mis. pembeli kembali beberapa hari kemudian), dan tetap berlaku setelah login,
 *   karena checkout mewajibkan login. Atribusi tidak hilang di tengah jalan.
 * - Yang menentukan akhirnya adalah checkout: affiliate yang belanja sendiri otomatis dicatat atas dirinya (cashback).
 * - Link belanja TIDAK membuat orang masuk tim distributor; itu hanya lewat link undangan (/invite/{kode}).
 */
class TrackReferral
{
    public const COOKIE = 'ref';
    public const COOKIE_MINUTES = 60 * 24 * 30;

    public function handle(Request $request, Closure $next)
    {
        $clicked = $request->query('ref');

        if (is_string($clicked) && trim($clicked) !== '') {
            if ($this->apply(trim($clicked))) {
                cookie()->queue(self::COOKIE, trim($clicked), self::COOKIE_MINUTES);
            }
        } elseif (!session()->has('referral_affiliate_id')) {
            $saved = $request->cookie(self::COOKIE);
            if (is_string($saved) && $saved !== '' && !$this->apply($saved)) {
                // Pengaju sudah tidak aktif / kode tidak berlaku lagi: buang cookie-nya
                cookie()->queue(cookie()->forget(self::COOKIE));
            }
        }

        return $next($request);
    }

    /** Simpan referral ke sesi bila kodenya berlaku. */
    private function apply(string $code): bool
    {
        if (strlen($code) > 40) {
            return false;
        }

        $distributor = Distributor::where('referral_code', $code)->active()->first();
        if ($distributor) {
            // Penjualan lewat link distributor dikreditkan ke baris affiliate miliknya (komisi langsung)
            $affiliateId = Affiliate::where('user_id', $distributor->user_id)->active()->value('id');
            if (!$affiliateId) {
                return false;
            }

            session([
                'referral_code' => $code,
                'referral_affiliate_id' => $affiliateId,
                'referral_distributor_id' => $distributor->id,
                'referral_type' => 'distributor',
            ]);

            return true;
        }

        $affiliate = Affiliate::where('referral_code', $code)->active()->first();
        if ($affiliate) {
            session([
                'referral_code' => $code,
                'referral_affiliate_id' => $affiliate->id,
                'referral_type' => 'affiliate',
            ]);
            session()->forget('referral_distributor_id');

            return true;
        }

        return false;
    }
}
