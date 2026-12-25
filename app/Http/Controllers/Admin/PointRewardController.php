<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fafra\PointRedemption;
use App\Models\Fafra\PointReward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PointRewardController extends Controller
{
    private const RULES = ['name' => 'required|string|max:120', 'points' => 'required|integer|min:1', 'stock' => 'required|integer|min:0'];

    public function index()
    {
        return view('admin.fafra.rewards', [
            'rewards' => PointReward::orderBy('points')->get(),
            'redemptions' => PointRedemption::with('reward', 'user')->latest()->paginate(20),
        ]);
    }

    public function store(Request $request)
    {
        PointReward::create($request->validate(self::RULES));

        return back()->with('success', 'Hadiah ditambahkan.');
    }

    public function update(Request $request, PointReward $reward)
    {
        $reward->update($request->validate(self::RULES) + ['is_active' => $request->boolean('is_active')]);

        return back()->with('success', 'Hadiah disimpan.');
    }

    /** Sekali diputuskan tidak bisa diubah; penolakan mengembalikan stok (poin kembali sendiri). */
    public function decide(Request $request, PointRedemption $redemption)
    {
        $status = $request->validate(['status' => 'required|in:sent,rejected'])['status'];

        DB::transaction(function () use ($redemption, $status) {
            $row = PointRedemption::lockForUpdate()->findOrFail($redemption->id);
            if ($row->status !== 'pending') {
                return;
            }
            $row->update(['status' => $status]);
            if ($status === 'rejected') {
                $row->reward()->increment('stock');
            }
        });

        return back()->with('success', 'Penukaran diperbarui.');
    }
}
