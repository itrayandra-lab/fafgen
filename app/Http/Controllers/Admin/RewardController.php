<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Affiliate\Affiliate;
use App\Models\Affiliate\AffiliateCommission;
use App\Models\Affiliate\RewardLedger;
use App\Models\Affiliate\RewardRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RewardController extends \App\Http\Controllers\Controller
{
    /**
     * Number of months for the rolling commission leaderboard.
     * Configurable via config/affiliate.php or .env (AFFILIATE_LEADERBOARD_MONTHS).
     */
    private function getLeaderboardMonths(): int
    {
        return (int) config('affiliate.leaderboard_months', 3);
    }

    public function index()
    {
        $rules = RewardRule::orderBy('threshold_amount')->get();
        $currentPeriod = now()->format('Y-m');

        $ledger = RewardLedger::with(['affiliate.user', 'rewardRule'])
            ->where('period', $currentPeriod)
            ->latest()
            ->get();

        // Eligible affiliates (affiliates & distributors with monthly sales)
        $eligible = Affiliate::with('user')
            ->whereIn('tier', ['affiliate', 'distributor'])
            ->where('status', 'active')
            ->where('monthly_valid_sales', '>', 0)
            ->orderByDesc('monthly_valid_sales')
            ->get();

        // ── 3-Month Rolling Commission Leaderboard ──
        $leaderboard = $this->get3MonthLeaderboard();

        // Top performer this period
        $topPerformer = $leaderboard->first();

        // Bonus reward amount from config (set via .env or config/affiliate.php)
        // "Stay tuned" — currently 0 until reward details are finalized
        $topBonus = (float) config('affiliate.top_performer_bonus', 0);

        return view('admin.rewards.index', compact(
            'rules', 'ledger', 'eligible', 'currentPeriod',
            'leaderboard', 'topPerformer', 'topBonus'
        ));
    }

    /**
     * Build 3-month rolling commission leaderboard.
     * Sums total commission_amount from AffiliateCommission for the last N months.
     * Returns Collection sorted by total commission descending.
     */
    private function get3MonthLeaderboard(): \Illuminate\Support\Collection
    {
        $months = $this->getLeaderboardMonths();
        $cutoffDate = now()->subMonthsNoOverflow($months)->startOfMonth();

        return Affiliate::with('user')
            ->whereIn('tier', ['affiliate', 'distributor'])
            ->where('status', 'active')
            ->withSum([
                'commissions' => fn($q) => $q->where('created_at', '>=', $cutoffDate)
                    ->whereIn('status', ['pending', 'approved', 'paid'])
            ], 'commission_amount')
            ->get()
            ->map(fn($aff) => (object)[
                'id'               => $aff->id,
                'name'             => $aff->user->name,
                'tier'             => $aff->tier,
                'agent_tier'       => $aff->agent_tier,
                'tier_label'       => $aff->tier_label,
                'total_commission'  => (float) ($aff->commissions_sum_commission_amount ?? 0),
                'months'           => $months,
            ])
            ->filter(fn($item) => $item->total_commission > 0)
            ->sortByDesc('total_commission')
            ->values();
    }

    public function storeRule(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:255',
            'threshold_amount' => 'required|numeric|min:0',
            'reward_type'      => 'required|in:fixed,percentage',
            'fixed_value'      => 'nullable|numeric|min:0',
            'reward_rate'      => 'nullable|numeric|min:0|max:100',
            'max_value'        => 'nullable|numeric|min:0',
        ]);

        RewardRule::create([
            'name'             => $request->name,
            'threshold_amount' => $request->threshold_amount,
            'reward_type'      => $request->reward_type,
            'fixed_value'      => $request->fixed_value ?? 0,
            'reward_rate'      => $request->reward_rate ?? 0,
            'max_value'        => $request->max_value ?? 0,
            'is_active'        => true,
        ]);

        return back()->with('success', 'Reward rule berhasil ditambahkan.');
    }

    public function processMonthly()
    {
        $currentPeriod = now()->format('Y-m');
        $rules = RewardRule::active()->orderByDesc('threshold_amount')->get();

        if ($rules->isEmpty()) {
            return back()->with('error', 'Belum ada reward rule aktif.');
        }

        // Use 'affiliate' and 'distributor' — not 'agent'
        $affiliates = Affiliate::whereIn('tier', ['affiliate', 'distributor'])
            ->where('status', 'active')
            ->where('monthly_valid_sales', '>', 0)
            ->get();

        $count = 0;
        foreach ($affiliates as $affiliate) {
            // Skip if already processed this period
            if (RewardLedger::where('affiliate_id', $affiliate->id)->where('period', $currentPeriod)->exists()) {
                continue;
            }

            // Find the highest rule that the affiliate qualifies for
            $matchedRule = null;
            foreach ($rules as $rule) {
                if ($affiliate->monthly_valid_sales >= $rule->threshold_amount) {
                    $matchedRule = $rule;
                    break;
                }
            }

            if ($matchedRule) {
                $rewardValue = $matchedRule->calculateReward($affiliate->monthly_valid_sales);

                RewardLedger::create([
                    'affiliate_id'   => $affiliate->id,
                    'period'         => $currentPeriod,
                    'sales_amount'   => $affiliate->monthly_valid_sales,
                    'reward_rule_id' => $matchedRule->id,
                    'reward_value'   => $rewardValue,
                    'status'         => 'pending',
                ]);

                $count++;
            }
        }

        return back()->with('success', "{$count} reward berhasil diproses untuk periode {$currentPeriod}.");
    }

    public function approveReward(RewardLedger $rewardLedger)
    {
        $newStatus = $rewardLedger->status === 'pending' ? 'approved' : 'issued';
        $data = ['status' => $newStatus];

        if ($newStatus === 'issued') {
            $data['issued_at'] = now();
        }

        $rewardLedger->update($data);

        return back()->with('success', "Reward status diubah ke {$newStatus}.");
    }
}
