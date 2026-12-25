<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fafra\Tier;
use App\Models\SiteSetting;
use App\Services\Fafra\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Peringkat mitra dan skema bonus FAFGEN. */
class RankController extends Controller
{
    private const RULES = [
        'mode' => 'required|in:margin,tiered',
        'bonus_personal_rate' => 'required|integer|between:0,50',
        'bonus_personal_target' => 'required|integer|min:0',
        'bonus_group_rate' => 'required|integer|between:0,50',
        'bonus_group_target' => 'required|integer|min:0',
        'tp_value' => 'required|integer|min:1',
        'points_per_unit' => 'required|integer|min:0',
        'distributor_rate' => 'required|integer|between:0,50',
    ];

    public function index()
    {
        return view('admin.fafra.ranks', [
            'tiers' => Tier::orderBy('level')->get(),
            'plan' => collect(array_keys(self::RULES))->mapWithKeys(fn ($k) => [$k => Plan::value($k)]),
        ]);
    }

    public function update(Request $request)
    {
        $pct = 'required|integer|between:0,50';
        $int = 'required|integer|min:0';
        $level = 'required|integer|between:0,'.Tier::max('level');
        $data = $request->validate([
            'plan' => 'required|array',
            'tiers' => 'required|array|size:'.Tier::count(),
            'tiers.*.name' => 'required|string|max:40',
            'tiers.*.discount' => $pct, 'tiers.*.group_rate' => $pct, 'tiers.*.min_points' => $int,
            'tiers.*.leg_level' => $level, 'tiers.*.leg_count' => $int,
            'tiers.*.leg2_level' => $level, 'tiers.*.leg2_count' => $int,
        ] + collect(self::RULES)->mapWithKeys(fn ($r, $k) => ["plan.{$k}" => $r])->all());

        DB::transaction(function () use ($data) {
            foreach ($data['tiers'] as $row => $values) {
                Tier::where('level', $row)->firstOrFail()->update($values);
            }
            foreach ($data['plan'] as $key => $value) {
                SiteSetting::updateOrCreate(['key' => 'plan_'.$key], ['value' => (string) $value, 'group' => 'fafra', 'is_active' => true]);
            }
        });

        return back()->with('success', 'Peringkat dan skema bonus disimpan. Berlaku pada perhitungan berikutnya.');
    }
}
