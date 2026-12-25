<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Affiliate\Affiliate;
use App\Models\Affiliate\AffiliateTier;
use App\Models\AffiliateSettings;
use App\Services\AffiliateRates;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Pengaturan Komisi & Level (admin): level affiliate bisa ditambah/diubah/dihapus tanpa mengubah kode.
 * Angka yang disimpan di sini langsung dipakai tutup buku, dashboard, dan teks ke affiliate (lihat AffiliateRates).
 */
class AffiliateSettingsController extends Controller
{
    public function index()
    {
        $tiers = AffiliateRates::tiers();
        $distributorRate = AffiliateRates::distributorDirect();
        $lockedCounts = Affiliate::whereNotNull('locked_tier')->selectRaw('locked_tier, COUNT(*) n')->groupBy('locked_tier')->pluck('n', 'locked_tier')->all();

        return view('admin.tiering-settings.index', compact('tiers', 'distributorRate', 'lockedCounts'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'distributor_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'start_tier' => ['required'],
            'tiers' => ['required', 'array', 'min:1', 'max:12'],
            'tiers.*.key' => ['nullable', 'string', 'max:30'],
            'tiers.*.name' => ['required', 'string', 'max:60'],
            'tiers.*.min_sales' => ['required', 'numeric', 'min:0', 'max:100000000000'],
            'tiers.*.commission_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'tiers.*.override_rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ], [
            'tiers.required' => 'Harus ada minimal satu level.',
            'tiers.*.name.required' => 'Nama level tidak boleh kosong.',
            'tiers.*.min_sales.required' => 'Batas penjualan tiap level harus diisi.',
            'tiers.*.min_sales.numeric' => 'Batas penjualan harus berupa angka.',
            'tiers.*.min_sales.min' => 'Batas penjualan tidak boleh negatif.',
            'tiers.*.commission_rate.required' => 'Persen komisi tiap level harus diisi.',
            'tiers.*.commission_rate.numeric' => 'Persen komisi harus berupa angka.',
            'tiers.*.commission_rate.max' => 'Persen komisi maksimal 100.',
            'tiers.*.commission_rate.min' => 'Persen komisi tidak boleh negatif.',
            'tiers.*.override_rate.required' => 'Persen override tiap level harus diisi.',
            'tiers.*.override_rate.numeric' => 'Persen override harus berupa angka.',
            'tiers.*.override_rate.max' => 'Persen override maksimal 100.',
            'tiers.*.override_rate.min' => 'Persen override tidak boleh negatif.',
            'distributor_rate.required' => 'Persen komisi distributor harus diisi.',
            'distributor_rate.numeric' => 'Persen komisi distributor harus berupa angka.',
            'distributor_rate.max' => 'Persen komisi distributor maksimal 100.',
        ]);

        $rows = $data['tiers']; // kunci asli dipertahankan: baris yang dihapus di tengah membuat nomor tidak berurutan

        // Aturan yang menjaga level tetap masuk akal
        $names = array_map(fn ($r) => mb_strtolower(trim($r['name'])), $rows);
        if (count($names) !== count(array_unique($names))) {
            return back()->withInput()->withErrors(['tiers' => 'Nama level tidak boleh sama. Beri nama berbeda untuk tiap level.']);
        }

        $limits = array_map(fn ($r) => (float) $r['min_sales'], $rows);
        if (count($limits) !== count(array_unique($limits))) {
            return back()->withInput()->withErrors(['tiers' => 'Batas penjualan tiap level harus berbeda.']);
        }
        if (min($limits) > 0) {
            return back()->withInput()->withErrors(['tiers' => 'Harus ada satu level dengan batas penjualan Rp 0 (level terendah), supaya penjualan kecil pun punya level.']);
        }

        $startIndex = (string) $data['start_tier'];
        if (!isset($rows[$startIndex])) {
            return back()->withInput()->withErrors(['start_tier' => 'Pilih level awal untuk affiliate yang baru mendaftar.']);
        }

        // Level lama yang dihapus tidak boleh sedang dikunci pada seorang affiliate
        $existing = AffiliateTier::pluck('id', 'key')->all();
        $keptKeys = [];
        foreach ($rows as $row) {
            if (!empty($row['key']) && isset($existing[$row['key']])) {
                $keptKeys[] = $row['key'];
            }
        }
        $removed = array_values(array_diff(array_keys($existing), $keptKeys));
        if ($removed) {
            $locked = Affiliate::whereIn('locked_tier', $removed)->count();
            if ($locked > 0) {
                return back()->withInput()->withErrors(['tiers' => "Level yang akan dihapus masih dikunci pada {$locked} affiliate. Lepas kunci level mereka dulu di halaman affiliate."]);
            }
        }

        DB::transaction(function () use ($rows, $startIndex, $removed, $existing, $data) {
            // Urutan tampil mengikuti batas penjualan; kunci level baru dibuat dari namanya
            $order = collect($rows)->map(fn ($r, $i) => ['i' => $i, 'min' => (float) $r['min_sales']])->sortBy('min')->pluck('i')->flip()->all();

            $usedKeys = array_keys($existing);
            foreach ($rows as $i => $row) {
                $key = (!empty($row['key']) && isset($existing[$row['key']])) ? $row['key'] : $this->newKey($row['name'], $usedKeys);
                $usedKeys[] = $key;

                AffiliateTier::updateOrCreate(['key' => $key], [
                    'name' => trim($row['name']),
                    'min_sales' => (float) $row['min_sales'],
                    'commission_rate' => (float) $row['commission_rate'],
                    'override_rate' => (float) $row['override_rate'],
                    'is_start' => (string) $i === $startIndex,
                    'sort_order' => ($order[$i] ?? $i) + 1,
                ]);
            }

            if ($removed) {
                AffiliateTier::whereIn('key', $removed)->delete();
            }

            AffiliateSettings::updateOrCreate(
                ['key' => AffiliateRates::DISTRIBUTOR_SETTING_KEY],
                ['value' => (string) (float) $data['distributor_rate'], 'group' => AffiliateSettings::GROUP_COMMISSION, 'type' => 'number']
            );
        });

        // Angka baru langsung dipakai tutup buku berikutnya dan tampilan dashboard
        AffiliateRates::forget();

        return redirect()->route('admin.tiering-settings.index')
            ->with('success', 'Pengaturan disimpan. Komisi yang sudah disetujui atau dibayar tidak berubah; komisi yang masih pending ikut angka baru saat tutup buku berikutnya.');
    }

    /** Kunci unik dari nama level: "Platinum Plus" -> platinum_plus. */
    private function newKey(string $name, array $used): string
    {
        $base = Str::of(Str::slug($name, '_'))->limit(24, '')->toString() ?: 'level';
        $key = $base;
        $i = 2;
        while (in_array($key, $used, true)) {
            $key = $base . '_' . $i++;
        }

        return $key;
    }
}
