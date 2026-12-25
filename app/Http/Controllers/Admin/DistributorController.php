<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Affiliate\Affiliate;
use App\Models\Distributor\Distributor;
use App\Models\User\User;
use Illuminate\Http\Request;

class DistributorController extends \App\Http\Controllers\Controller
{
    public function index(Request $request)
    {
        $query = Affiliate::with(['user', 'children'])
            ->where('tier', 'distributor');

        if ($request->filled('q')) {
            $search = $request->q;
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
        }

        $distributors = $query->latest()->paginate(20)->withQueryString();

        $stats = [
            'total'    => Affiliate::where('tier', 'distributor')->count(),
            'total_revenue' => \App\Models\Ecommerce\Order::whereHas('affiliate', fn($q) => $q->where('tier', 'distributor'))
                ->where('payment_status', 'paid')->sum('total'),
            'total_orders' => \App\Models\Ecommerce\Order::whereHas('affiliate', fn($q) => $q->where('tier', 'distributor'))
                ->count(),
        ];

        $topByRevenue = Affiliate::with('user')->where('tier', 'distributor')
            ->withSum(['orders as revenue' => fn($q) => $q->where('payment_status', 'paid')], 'total')
            ->orderByDesc('revenue')
            ->take(5)
            ->get();

        return view('admin.distributors.index', compact('distributors', 'stats', 'topByRevenue'));
    }

    public function create(Request $request)
    {
        $preset = $request->query('preset', 'distributor');
        return view('admin.distributors.create')->with('preset', $preset);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'required|string|max:20',
            'password' => 'required|string|min:6',
            'notes'    => 'nullable|string',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'username' => \Illuminate\Support\Str::slug($data['name']) . rand(10, 99),
            'email'    => $data['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($data['password']),
            'role'     => 'user',
        ]);

        $distributor = Distributor::create([
            'user_id'       => $user->id,
            'referral_code' => Distributor::generateReferralCode($data['name']),
            'channel'      => 'external',
            'status'       => 'active',
            'notes'        => $data['notes'] ?? null,
        ]);

        $discount = Affiliate::TIER_DISCOUNTS['distributor'];
        Affiliate::create([
            'user_id'          => $user->id,
            'distributor_id'   => $distributor->id,
            'tier'             => 'distributor',
            'agent_tier'       => null,
            'referral_code'    => Affiliate::generateReferralCode($data['name']),
            'channel'          => 'external',
            'discount_percent' => $discount,
            'commission_rate'  => \App\Services\AffiliateRates::distributorDirect(),
            'status'           => 'active',
            'notes'            => $data['notes'] ?? null,
        ]);

        return redirect()->route('admin.distributors.index')
            ->with('success', "Distributor {$data['name']} berhasil ditambahkan. Referral code: {$distributor->referral_code}");
    }

    public function show(Affiliate $distributor)
    {
        if ($distributor->tier !== 'distributor') {
            abort(404, 'Not a distributor');
        }

        // Get the Distributor record for this user to use relationships
        $distributorRecord = $distributor->user->distributor;

        // Load relationships
        $distributor->load(['user', 'orders.items']);

        // All affiliates under this distributor (by distributor_id)
        // Include all tiers except the distributor itself
        $affiliates = \App\Models\Affiliate\Affiliate::where('distributor_id', $distributorRecord->id)
            ->where('tier', '!=', 'distributor')
            ->with('user')
            ->get();

        // Also include other distributors that belong under this distributor's channel (optional)
        // For now, just show regular affiliates

        // Orders through this distributor's own referral
        $orders = $distributor->orders()->with('user', 'items.product')->latest()->take(20)->get();

        // All paid orders (own + team) for total sales
        $allIds = $affiliates->pluck('id')->toArray();
        $allPaidOrders = \App\Models\Ecommerce\Order::whereIn('affiliate_id', $allIds)
            ->where('payment_status', 'paid')
            ->with('items.product')
            ->get();

        // Total sales base (HET × qty)
        $totalSalesBase = 0;
        foreach ($allPaidOrders as $order) {
            foreach ($order->items as $item) {
                $het = $item->product ? (float) $item->product->price : (float) $item->product_price;
                $totalSalesBase += $het * $item->quantity;
            }
        }

        // Penjualan periode komisi berjalan (26-25): angka yang sama dengan yang dipakai tutup buku
        $service = app(\App\Services\AffiliateCommissionService::class);
        $period = \App\Support\CommissionPeriod::current();
        $teamSalesByAffiliate = $service->salesByAffiliate($period, $allIds);
        $monthTeamSales = array_sum($teamSalesByAffiliate);
        $ownSalesBase = $service->salesFor($distributor->id, $period);

        // Komisi langsung distributor (tanpa ambang)
        $directCommission = round($ownSalesBase * \App\Services\AffiliateRates::distributorDirect() / 100, 2);

        // Override dari tiap affiliate bawahan: level dan persen mengikuti penjualan periode ini
        $overrideBreakdown = [];
        $overrideTotal = 0;
        foreach ($affiliates as $child) {
            $childSales = $teamSalesByAffiliate[$child->id] ?? 0;
            if ($childSales <= 0) continue;
            $level = \App\Services\AffiliateRates::levelFor($childSales);
            $rate = \App\Services\AffiliateRates::overrideRate($level);
            $amount = round($childSales * $rate / 100, 2);
            $overrideBreakdown[] = [
                'name'   => $child->user->name,
                'tier'   => ucfirst($level),
                'sales'  => $childSales,
                'rate'   => $rate,
                'amount' => $amount,
            ];
            $overrideTotal += $amount;
        }

        $projectedTotal = $directCommission + $overrideTotal;

        $salesStats = [
            'total_orders'            => $allPaidOrders->count(),
            'total_sales'             => $totalSalesBase,
            'own_sales'               => $ownSalesBase,
            'team_sales'              => $totalSalesBase - $ownSalesBase,
            'month_team_sales'        => $monthTeamSales,
            'own_sales_this_month'   => $ownSalesBase,
            'direct_commission'       => $directCommission,
            'direct_commission_rate'  => \App\Services\AffiliateRates::distributorDirect(),
            'override_total'          => $overrideTotal,
            'override_breakdown'      => $overrideBreakdown,
            'projected_commission'   => $projectedTotal,
        ];

        return view('admin.distributors.show', compact('distributor', 'affiliates', 'orders', 'salesStats'));
    }

    public function edit(Affiliate $distributor)
    {
        if ($distributor->tier !== 'distributor') {
            abort(404, 'Not a distributor');
        }

        $distributor->load('user');
        return view('admin.distributors.edit', compact('distributor'));
    }

    public function update(Request $request, Affiliate $distributor)
    {
        if ($distributor->tier !== 'distributor') {
            abort(404, 'Not a distributor');
        }

        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $distributor->user_id,
            'tier'     => 'required|in:distributor',
            'discount_percent' => 'required|numeric|min:0|max:100',
            'status'   => 'required|in:active,inactive,suspended',
            'notes'    => 'nullable|string',
            // Bank & payout info
            'bank_name'       => 'nullable|string|max:100',
            'bank_branch'     => 'nullable|string|max:100',
            'bank_account'    => 'nullable|string|max:50',
            'account_holder'  => 'nullable|string|max:100',
            'npwp'           => 'nullable|string|max:25|unique:affiliates,npwp,' . $distributor->id,
            'address'        => 'nullable|string|max:500',
            'province'       => 'nullable|string|max:100',
            'city'           => 'nullable|string|max:100',
        ]);

        $distributor->user->update([
            'name'  => $data['name'],
            'email' => $data['email'],
        ]);

        $distributor->update([
            'discount_percent' => $data['discount_percent'],
            'status'           => $data['status'],
            'notes'            => $data['notes'] ?? null,
            // Bank & payout
            'bank_name'       => $data['bank_name'] ?? null,
            'bank_branch'     => $data['bank_branch'] ?? null,
            'bank_account'    => $data['bank_account'] ?? null,
            'account_holder'  => $data['account_holder'] ?? null,
            'npwp'           => $data['npwp'] ?? null,
            'address'        => $data['address'] ?? null,
            'province'       => $data['province'] ?? null,
            'city'           => $data['city'] ?? null,
        ]);

        return redirect()->route('admin.distributors.index')
            ->with('success', 'Data distributor berhasil diperbarui.');
    }
}
