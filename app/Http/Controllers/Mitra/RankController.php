<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Fafra\PointRedemption;
use App\Models\Fafra\PointReward;
use App\Models\Fafra\Tier;
use App\Services\Fafra\NetworkPlan;
use App\Services\Fafra\Points;
use App\Support\CommissionPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Peringkat, tim, tautan ajak, dan hadiah poin milik mitra. */
class RankController extends Controller
{
    public function index(Request $request, NetworkPlan $plan)
    {
        $affiliate = $request->user()->affiliate;
        $stat = $plan->stats(CommissionPeriod::current())[$affiliate->id];
        $tiers = Tier::byLevel();

        return view('member.fafra.rank', [
            'affiliate' => $affiliate,
            'stat' => $stat,
            'tiers' => $tiers,
            'current' => $tiers[$affiliate->rank_level],
            'next' => $tiers->get(max($affiliate->rank_level, $stat['rank']) + 1),
            'team' => $affiliate->children()->with('user')->get(),
        ]);
    }

    /** Persetujuan tampil di pencarian mitra berdasarkan kota. */
    public function listing(Request $request)
    {
        $data = $request->validate(['city' => 'nullable|string|max:80']);
        $request->user()->affiliate->forceFill(['city' => $data['city'] ?? null, 'listed_in_finder' => $request->boolean('listed')])->save();

        return back()->with('success', 'Pengaturan direktori disimpan.');
    }

    public function rewards(Request $request)
    {
        return view('member.fafra.rewards', [
            'balance' => Points::balance($request->user()),
            'rewards' => PointReward::where('is_active', true)->orderBy('points')->get(),
            'history' => PointRedemption::with('reward')->where('user_id', $request->user()->id)->latest()->get(),
        ]);
    }

    public function redeem(Request $request, PointReward $reward)
    {
        $user = $request->user();
        $error = DB::transaction(function () use ($user, $reward) {
            // Kunci baris user agar dua penukaran bersamaan tidak memakai poin yang sama.
            DB::table('users')->where('id', $user->id)->lockForUpdate()->first();
            $item = PointReward::lockForUpdate()->findOrFail($reward->id);
            if (! $item->is_active || $item->stock < 1) {
                return 'Hadiah sedang habis.';
            }
            if (Points::balance($user) < $item->points) {
                return 'Poin belum cukup.';
            }
            $item->decrement('stock');
            PointRedemption::create(['user_id' => $user->id, 'point_reward_id' => $item->id, 'points' => $item->points]);

            return null;
        });

        return back()->with($error ? 'error' : 'success', $error ?? 'Penukaran dicatat. Admin akan memprosesnya.');
    }
}
