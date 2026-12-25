<?php

namespace App\Services\Fafra;

use App\Models\Affiliate\Affiliate;
use App\Models\Fafra\Prospect;

/** Alur kerja mitra baru, berurutan. Dipakai sidebar dan beranda mitra. */
class MemberFlow
{
    /** @return array<int, array{title: string, text: string, done: bool, route: string, action: string}> */
    public static function steps(Affiliate $affiliate): array
    {
        $contacts = Prospect::where('user_id', $affiliate->user_id)->count();

        return [
            ['title' => 'Verifikasi akun', 'text' => 'KTP dan rekening, supaya komisi bisa ditransfer.', 'done' => (bool) $affiliate->is_verified, 'route' => 'affiliate.verification', 'action' => 'Verifikasi sekarang'],
            ['title' => 'Catat 10 kontak', 'text' => min($contacts, 10).' dari 10 kontak sudah dicatat.', 'done' => $contacts >= 10, 'route' => 'fafra.training.prospects', 'action' => 'Tambah kontak'],
            ['title' => 'Penjualan pertama', 'text' => 'Bagikan tautan belanjamu ke kontak tersebut.', 'done' => $affiliate->orders()->exists(), 'route' => 'affiliate.linktree', 'action' => 'Siapkan tautan'],
            ['title' => 'Ajak rekan', 'text' => 'Bangun tim lewat tautan ajakmu.', 'done' => $affiliate->children()->exists(), 'route' => 'fafra.rank', 'action' => 'Lihat tautan ajak'],
        ];
    }
}
