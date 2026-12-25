<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Affiliate\Affiliate;
use App\Models\User\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AffiliateController extends \App\Http\Controllers\Controller
{
    public function index(Request $request)
    {
        // Affiliates only — distributors have their own page
        $query = Affiliate::with(['user', 'parent.user', 'children'])
            ->where('tier', 'affiliate')
            ->withCount('orders');

        // Filter by sub-tier (basic/growth/champion)
        if ($request->filled('agent_tier')) {
            $query->where('agent_tier', $request->agent_tier);
        }

        // Filter by parent distributor
        if ($request->filled('parent_id')) {
            $query->where('parent_id', $request->parent_id);
        }

        // Search
        if ($request->filled('q')) {
            $search = $request->q;
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
        }

        $affiliates = $query->latest()->paginate(20)->withQueryString();
        // Distributors for parent filter
        $distributorsInternal = Affiliate::where('tier', 'distributor')
            ->where('channel', 'internal')
            ->with('user')->get();

        $distributorsExternal = Affiliate::where('tier', 'distributor')
            ->where('channel', 'external')
            ->with('user')->get();

        $stats = [
            'total'          => Affiliate::count(),
            'distributors'   => Affiliate::where('tier', 'distributor')->count(),
            'affiliators'    => Affiliate::where('tier', 'affiliate')->count(),
            'basic'          => Affiliate::where('tier', 'affiliate')->where('agent_tier', 'basic')->count(),
            'growth'         => Affiliate::where('tier', 'affiliate')->where('agent_tier', 'growth')->count(),
            'champion'       => Affiliate::where('tier', 'affiliate')->where('agent_tier', 'champion')->count(),
            'total_revenue'  => \App\Models\Ecommerce\Order::whereNotNull('affiliate_id')->where('payment_status', 'paid')->sum('total'),
            'total_orders'   => \App\Models\Ecommerce\Order::whereNotNull('affiliate_id')->count(),
        ];

        // Top affiliates by revenue
        $topByRevenue = Affiliate::with('user')
            ->where('tier', 'affiliate')
            ->withSum(['orders as revenue' => fn($q) => $q->where('payment_status', 'paid')], 'total')
            ->orderByDesc('revenue')
            ->take(5)
            ->get();

        // Top affiliates by order count
        $topByOrders = Affiliate::with('user')
            ->where('tier', 'affiliate')
            ->withCount(['orders as paid_orders_count' => fn($q) => $q->where('payment_status', 'paid')])
            ->orderByDesc('paid_orders_count')
            ->take(5)
            ->get();

        // Revenue per channel (for chart)
        $revenueByChannel = \App\Models\Ecommerce\Order::whereNotNull('affiliate_id')
            ->where('payment_status', 'paid')
            ->join('affiliates', 'orders.affiliate_id', '=', 'affiliates.id')
            ->selectRaw("COALESCE(affiliates.channel, 'other') as channel, SUM(orders.total) as total")
            ->groupBy('channel')
            ->pluck('total', 'channel')
            ->toArray();

        // Orders per month (last 6 months)
        $ordersPerMonth = collect(range(5, 0))->map(function ($i) {
            $date = now()->subMonthsNoOverflow($i);
            return [
                'month' => $date->format('M'),
                'count' => \App\Models\Ecommerce\Order::whereNotNull('affiliate_id')
                    ->whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
            ];
        });

        // Statistik per level mengikuti daftar level di Pengaturan Komisi
        $levelStats = collect(\App\Services\AffiliateRates::tiers())->map(fn ($t) => [
            'key' => $t['key'], 'name' => $t['name'], 'rate' => $t['rate'],
            'count' => Affiliate::where('tier', 'affiliate')->where('agent_tier', $t['key'])->count(),
        ])->all();

        return view('admin.affiliates.index', compact(
            'affiliates', 'stats', 'topByRevenue', 'topByOrders',
            'revenueByChannel', 'ordersPerMonth', 'distributorsInternal', 'distributorsExternal', 'levelStats'
        ));
    }

    public function create()
    {
        $distributors = Affiliate::distributors()->active()->with('user')->get();
        return view('admin.affiliates.create', compact('distributors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'phone'     => 'required|string|max:20',
            'password'  => 'required|string|min:6',
            'tier'      => 'required|in:distributor,affiliate',
            'parent_id' => 'nullable|exists:affiliates,id',
            'channel'   => 'nullable|string|max:100',
            'notes'     => 'nullable|string',
            'preset'    => 'nullable|string',
        ]);

        // Distributor cannot have a parent
        if ($data['tier'] === 'distributor' && !empty($data['parent_id'])) {
            return back()->withErrors(['parent_id' => __('messages.admin_distributor_highest_tier')])->withInput();
        }

        // Affiliate channel follows parent
        if ($data['tier'] === 'affiliate') {
            if (!empty($data['parent_id'])) {
                $parent = Affiliate::find($data['parent_id']);
                if ($parent && $parent->channel) {
                    $data['channel'] = $parent->channel;
                }
            } else {
                $data['channel'] = null;
            }
        }

        $user = User::create([
            'name'     => $data['name'],
            'username' => Str::slug($data['name']) . rand(10, 99),
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'user',
        ]);

        $isDistributor  = $data['tier'] === 'distributor';
        $agentTier      = $isDistributor ? null : \App\Services\AffiliateRates::startLevel();
        $commissionRate = $isDistributor
            ? \App\Services\AffiliateRates::distributorDirect()  // 20%
            : \App\Services\AffiliateRates::affiliateRate(\App\Services\AffiliateRates::startLevel());
        $discount       = $isDistributor ? Affiliate::TIER_DISCOUNTS['distributor'] : 0;

        Affiliate::create([
            'user_id'          => $user->id,
            'parent_id'        => $isDistributor ? null : ($data['parent_id'] ?: null),
            'tier'             => $data['tier'],
            'agent_tier'       => $agentTier,
            'referral_code'    => Affiliate::generateReferralCode($data['name']),
            'channel'          => $data['channel'] ?: null,
            'discount_percent' => $discount,
            'commission_rate'  => $commissionRate,
            'status'           => 'active',
            'notes'            => $data['notes'] ?? null,
        ]);

        if ($isDistributor) {
            return redirect()->route('admin.distributors.index')
                ->with('success', "Distributor {$data['name']} berhasil ditambahkan.");
        }

        return redirect()->route('admin.affiliates.index')
            ->with('success', "Affiliate {$data['name']} berhasil ditambahkan.");
    }

    public function show(Affiliate $affiliate)
    {
        $affiliate->load(['user', 'parent.user', 'children.user', 'orders']);

        $descendants = $this->getDescendants($affiliate);

        // Orders through this affiliate's referral
        $orders = $affiliate->orders()->with('user')->latest()->take(20)->get();

        return view('admin.affiliates.show', compact('affiliate', 'descendants', 'orders'));
    }

    public function edit(Affiliate $affiliate)
    {
        $affiliate->load('user');
        $distributors = Affiliate::distributors()->active()->with('user')->where('id', '!=', $affiliate->id)->get();
        return view('admin.affiliates.edit', compact('affiliate', 'distributors'));
    }

    public function update(Request $request, Affiliate $affiliate)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:users,email,' . $affiliate->user_id,
            'tier'             => 'required|in:distributor,affiliate',
            'parent_id'        => 'nullable|exists:affiliates,id',
            'channel'          => 'nullable|string|max:100',
            'discount_percent' => 'required|numeric|min:0|max:100',
            'status'           => 'required|in:active,inactive,suspended',
            'notes'            => 'nullable|string',
        ]);

        // Tier tidak bisa diubah lewat form edit: naik/turun jenjang hanya lewat aksi promote/demote
        // (yang juga mengurus data distributor). Distributor tidak punya atasan.
        $data['tier'] = $affiliate->tier;
        if ($data['tier'] === 'distributor') {
            $data['parent_id'] = null;
        }

        // Affiliate channel follows parent
        if ($data['tier'] === 'affiliate') {
            $parentId = $data['parent_id'] ?? null;
            if ($parentId) {
                $parent = Affiliate::find($parentId);
                if ($parent && $parent->channel) {
                    $data['channel'] = $parent->channel;
                }
            } else {
                $data['channel'] = null;
            }
        }

        $affiliate->user->update([
            'name'  => $data['name'],
            'email' => $data['email'],
        ]);

        $affiliate->update([
            'tier'             => $data['tier'],
            'parent_id'        => $data['parent_id'] ?? null,
            'channel'          => $data['channel'] ?? null,
            'discount_percent' => $data['discount_percent'],
            'status'           => $data['status'],
            'notes'            => $data['notes'] ?? null,
        ]);

        if ($affiliate->tier === 'distributor') {
            return redirect()->route('admin.distributors.index')
                ->with('success', 'Data distributor berhasil diperbarui.');
        }

        return redirect()->route('admin.affiliates.index')
            ->with('success', 'Data affiliate berhasil diperbarui.');
    }

    /** Nonaktifkan: akses diblokir, seluruh riwayat tetap tersimpan dan terlihat oleh admin. */
    public function deactivate(Affiliate $affiliate)
    {
        $affiliate->update(['status' => 'inactive']);

        return back()->with('success', "{$affiliate->user->name} dinonaktifkan. Riwayatnya tetap tersimpan.");
    }

    public function reactivate(Affiliate $affiliate)
    {
        $affiliate->update(['status' => 'active']);

        return back()->with('success', "{$affiliate->user->name} diaktifkan kembali.");
    }

    /**
     * Hapus permanen. Hanya untuk akun yang sudah dinonaktifkan, dengan mengetik nama sebagai konfirmasi.
     * KTP dan selfie ikut dihapus; KTP-nya tidak bisa dipakai mendaftar lagi.
     */
    public function destroy(Request $request, Affiliate $affiliate)
    {
        $name = $affiliate->user?->name ?? '';

        if (!in_array($affiliate->status, ['inactive', 'suspended'], true)) {
            return back()->with('error', 'Nonaktifkan dulu sebelum menghapus permanen.');
        }
        if (trim((string) $request->input('confirm_name')) !== $name) {
            return back()->with('error', 'Nama konfirmasi tidak sama. Penghapusan dibatalkan.');
        }
        if ($affiliate->children()->exists()) {
            return back()->with('error', 'Masih punya affiliate bawahan. Pindahkan atau hapus mereka dulu.');
        }
        if ($affiliate->commissions()->whereIn('status', ['pending', 'approved'])->exists()) {
            return back()->with('error', 'Masih ada komisi yang belum dibayar. Selesaikan atau batalkan (void) dulu.');
        }

        foreach ([$affiliate->ktp_photo_path, $affiliate->selfie_photo_path] as $path) {
            if ($path) {
                \Illuminate\Support\Facades\Storage::disk('local')->delete($path);
            }
        }
        if ($affiliate->ktp_number_hash) {
            \Illuminate\Support\Facades\DB::table('blocked_identities')->updateOrInsert(
                ['ktp_number_hash' => $affiliate->ktp_number_hash],
                ['reason' => 'Dihapus permanen oleh admin', 'created_at' => now(), 'updated_at' => now()]
            );
        }

        $affiliate->delete();

        return redirect()->route($affiliate->tier === 'distributor' ? 'admin.distributors.index' : 'admin.affiliates.index')
            ->with('success', "{$name} dihapus permanen.");
    }

    /**
     * Generate registration link for a distributor to invite affiliates.
     */
    public function generateInviteLink(Affiliate $affiliate)
    {
        // Only distributors can invite affiliates
        if ($affiliate->tier !== 'distributor') {
            return back()->with('error', 'Hanya Distributor yang bisa mengundang Affiliate.');
        }

        $distributor = $affiliate->user?->distributor;
        if (!$distributor || $distributor->isInternal()) {
            return back()->with('error', 'Distributor ini tidak punya link undangan (distributor internal FAFGEN menampung affiliate tanpa atasan secara otomatis).');
        }

        $link = route('distributor.invite', $distributor->referral_code);

        return back()->with('success', "Link pendaftaran Affiliate: {$link}");
    }

    /**
     * Recalculate monthly_valid_sales from paid orders and set sub-tier label.
     */
    public function evaluateTier(Affiliate $affiliate)
    {
        if ($affiliate->tier !== 'affiliate') {
            return back()->with('error', 'Evaluasi hanya untuk Affiliate.');
        }

        $period = \App\Support\CommissionPeriod::current();
        $monthSales = app(\App\Services\AffiliateCommissionService::class)->salesFor($affiliate->id, $period);
        $subTier = \App\Services\AffiliateCommissionService::tierFor($monthSales);

        $affiliate->update([
            'monthly_valid_sales' => $monthSales,
            'agent_tier'          => $subTier,
            'commission_rate'     => \App\Services\AffiliateRates::affiliateRate($subTier),
        ]);

        return back()->with('success', "{$affiliate->user->name} — Penjualan periode {$period->label()}: " . formatRupiah($monthSales) . " → Level: " . ucfirst($subTier));
    }

    /**
     * Kunci affiliate pada satu level khusus. Komisinya memakai level itu (bukan dari penjualan) sampai kunci dilepas.
     * Hanya admin. Berguna untuk kesepakatan khusus dengan affiliate tertentu.
     */
    public function lockTier(Request $request, Affiliate $affiliate)
    {
        if ($affiliate->tier !== 'affiliate') {
            return back()->with('error', 'Level khusus hanya untuk affiliate (distributor punya aturan sendiri).');
        }

        $data = $request->validate([
            'locked_tier' => 'required|string|max:30',
            'locked_tier_note' => 'nullable|string|max:255',
        ]);

        if (!\App\Services\AffiliateRates::exists($data['locked_tier'])) {
            return back()->with('error', 'Level tidak ditemukan. Muat ulang halaman lalu coba lagi.');
        }

        $affiliate->update([
            'locked_tier' => $data['locked_tier'],
            'locked_tier_note' => $data['locked_tier_note'] ?? null,
            'agent_tier' => $data['locked_tier'],
            'commission_rate' => \App\Services\AffiliateRates::affiliateRate($data['locked_tier']),
        ]);

        return back()->with('success', "{$affiliate->user->name} dikunci di level " . \App\Services\AffiliateRates::levelName($data['locked_tier'])
            . '. Komisinya memakai level ini sampai kunci dilepas.');
    }

    /** Lepas kunci: level kembali otomatis dari penjualan. */
    public function unlockTier(Affiliate $affiliate)
    {
        $sales = app(\App\Services\AffiliateCommissionService::class)->salesFor($affiliate->id, \App\Support\CommissionPeriod::current());
        $level = \App\Services\AffiliateRates::levelFor($sales);

        $affiliate->update([
            'locked_tier' => null,
            'locked_tier_note' => null,
            'agent_tier' => $level,
            'commission_rate' => \App\Services\AffiliateRates::affiliateRate($level),
        ]);

        return back()->with('success', "Kunci level {$affiliate->user->name} dilepas. Levelnya kembali otomatis dari penjualan.");
    }

    /**
     * Naikkan affiliate menjadi Distributor. Hanya admin (route berada di grup middleware 'admin').
     * Level Basic/Growth/Champion otomatis dari penjualan dan tidak diatur manual.
     */
    public function promote(Affiliate $affiliate, \App\Services\AffiliateTierService $tiers)
    {
        try {
            $distributor = $tiers->promoteToDistributor($affiliate);
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.distributors.index')
            ->with('success', "{$affiliate->user->name} sekarang Distributor. Kode undangan timnya: {$distributor->referral_code}");
    }

    /** Turunkan distributor menjadi affiliate biasa (hanya admin). */
    public function demote(Affiliate $affiliate, \App\Services\AffiliateTierService $tiers)
    {
        try {
            $tiers->demoteToAffiliate($affiliate);
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.affiliates.show', $affiliate)
            ->with('success', "{$affiliate->user->name} diturunkan menjadi Affiliate.");
    }

    private function getDescendants(Affiliate $affiliate): \Illuminate\Support\Collection
    {
        $descendants = collect();
        $children = $affiliate->children()->with('user')->get();

        foreach ($children as $child) {
            $descendants->push($child);
            $descendants = $descendants->merge($this->getDescendants($child));
        }

        return $descendants;
    }
}
