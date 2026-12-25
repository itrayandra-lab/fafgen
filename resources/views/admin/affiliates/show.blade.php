@extends('admin.layouts.app')
@section('title', 'Detail Affiliate — ' . $affiliate->user->name)
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Profile Card -->
    <div class="panel">
        <div class="text-center mb-4">
            <div class="w-20 h-20 mx-auto rounded-full bg-primary/10 flex items-center justify-center text-2xl font-bold text-primary">
                {{ strtoupper(substr($affiliate->user->name, 0, 2)) }}
            </div>
            <h4 class="font-bold text-lg mt-3">{{ $affiliate->user->name }}</h4>
            <p class="text-sm text-gray-500">{{ $affiliate->user->email }}</p>
            <span class="badge mt-2 {{ $affiliate->tier === 'distributor' ? 'bg-primary' : ($affiliate->tier === 'affiliate' ? 'bg-info' : 'bg-success') }}">
                {{ $affiliate->tier_label }}
            </span>
        </div>

        <div class="border-t pt-4 space-y-3 text-sm">
            <div class="flex justify-between"><span class="text-gray-500">Referral Code</span><code class="font-bold">{{ $affiliate->referral_code }}</code></div>
            <div class="flex justify-between"><span class="text-gray-500">Diskon</span><strong>{{ $affiliate->discount_percent }}%</strong></div>
            <div class="flex justify-between"><span class="text-gray-500">Channel</span><span>{{ $affiliate->channel ?? '-' }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Parent</span><span>{{ $affiliate->parent?->user?->name ?? 'Top Level' }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Status</span>
                <span class="badge {{ $affiliate->status === 'active' ? 'bg-success' : 'bg-danger' }}">{{ statusLabel($affiliate->status) }}</span>
            </div>
            <div class="flex justify-between"><span class="text-gray-500">Bergabung</span><span>{{ $affiliate->created_at->format('d M Y') }}</span></div>
        </div>

        <div class="mt-4 p-3 bg-gray-50 dark:bg-gray-800 rounded text-xs">
            <p class="font-medium mb-1">Referral Link:</p>
            <code class="break-all text-primary">{{ $affiliate->referral_link }}</code>
        </div>

        @php $linktreePage = \App\Models\LinktreePage::where('affiliate_id', $affiliate->id)->first(); @endphp
        @if($linktreePage)
        <div class="mt-3 p-3 bg-blue-50 dark:bg-blue-900/20 rounded text-xs">
            <p class="font-medium mb-1">🌐 Linktree:</p>
            <a href="{{ $linktreePage->public_url }}" target="_blank" class="break-all text-primary hover:underline">{{ $linktreePage->public_url }}</a>
            <p class="text-gray-400 mt-1">{{ $linktreePage->links()->count() }} links · Template: {{ $linktreePage->template }}</p>
        </div>
        @else
        <div class="mt-3 p-3 bg-gray-50 dark:bg-gray-800 rounded text-xs text-gray-400">
            🌐 Linktree belum dibuat.
        </div>
        @endif

        <div class="mt-4 flex gap-2">
            <a href="{{ route('admin.affiliates.edit', $affiliate) }}" class="btn btn-outline-primary flex-1">Edit</a>
            @if($affiliate->tier !== 'affiliate')
            <form action="{{ route('admin.affiliates.invite', $affiliate) }}" method="POST" class="flex-1">
                @csrf
                <button type="submit" class="btn btn-outline-info w-full">Generate Invite Link</button>
            </form>
            @endif
        </div>

        {{-- Naik/turun jenjang: hanya admin. Level Basic/Growth/Champion otomatis dari penjualan. --}}
        @if($affiliate->tier === 'affiliate')
        <div class="mt-4 p-3 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg border border-indigo-200">
            <p class="text-xs font-semibold text-indigo-600 mb-2">⬆️ Promosi ke Distributor</p>
            <p class="text-xs text-gray-500 mb-2">
                Untuk affiliate yang punya komunitas untuk diajak menjadi affiliate bawahan. Distributor mendapat
                <strong>{{ \App\Services\AffiliateRates::format(\App\Services\AffiliateRates::distributorDirect()) }}%</strong> dari penjualan sendiri
                + override dari affiliate bawahan
                ({{ \App\Services\AffiliateRates::format(\App\Services\AffiliateRates::overrideRate('champion')) }}–{{ \App\Services\AffiliateRates::format(\App\Services\AffiliateRates::overrideRate('basic')) }}%).
                Akun, riwayat penjualan, dan komisinya tetap.
            </p>
            <form action="{{ route('admin.affiliates.promote', $affiliate) }}" method="POST"
                  onsubmit="return confirm('Jadikan {{ $affiliate->user->name }} Distributor?')">
                @csrf
                <button type="submit" class="btn btn-outline-primary w-full btn-sm">→ Jadikan Distributor</button>
            </form>
        </div>
        @elseif($affiliate->tier === 'distributor')
        <div class="mt-4 p-3 bg-amber-50 dark:bg-amber-900/20 rounded-lg border border-amber-200">
            <p class="text-xs font-semibold text-amber-700 mb-2">⬇️ Turunkan ke Affiliate</p>
            <p class="text-xs text-gray-500 mb-2">Hanya bisa bila distributor ini tidak punya affiliate bawahan.</p>
            <form action="{{ route('admin.affiliates.demote', $affiliate) }}" method="POST"
                  onsubmit="return confirm('Turunkan {{ $affiliate->user->name }} menjadi Affiliate?')">
                @csrf
                <button type="submit" class="btn btn-outline-warning w-full btn-sm">Turunkan menjadi Affiliate</button>
            </form>
        </div>
        @endif

        @include('admin.partials.deactivate-delete', ['affiliate' => $affiliate])

        {{-- Kunci level khusus: hanya admin, hanya untuk affiliate --}}
        @if($affiliate->tier === 'affiliate')
        <div class="mt-4 p-3 bg-amber-50 dark:bg-amber-900/20 rounded-lg border border-amber-200">
            <p class="text-xs font-semibold text-amber-700 mb-1">🔒 Level khusus</p>
            @if($affiliate->locked_tier)
                <p class="text-xs text-gray-600 mb-2">
                    Dikunci di <strong>{{ \App\Services\AffiliateRates::levelName($affiliate->locked_tier) }}</strong>
                    ({{ \App\Services\AffiliateRates::format(\App\Services\AffiliateRates::affiliateRate($affiliate->locked_tier)) }}%) apa pun penjualannya.
                    @if($affiliate->locked_tier_note)<br>Catatan: {{ $affiliate->locked_tier_note }}@endif
                </p>
                <form action="{{ route('admin.affiliates.unlock-tier', $affiliate) }}" method="POST" onsubmit="return confirm('Lepas kunci level? Levelnya kembali otomatis dari penjualan.')">
                    @csrf
                    <button type="submit" class="btn btn-outline-warning w-full btn-sm">Lepas kunci level</button>
                </form>
            @else
                <p class="text-xs text-gray-500 mb-2">Normalnya level otomatis dari penjualan. Kunci hanya bila ada kesepakatan khusus dengan affiliate ini.</p>
                <form action="{{ route('admin.affiliates.lock-tier', $affiliate) }}" method="POST" class="space-y-2">
                    @csrf
                    <select name="locked_tier" class="form-select text-sm" required>
                        @foreach(\App\Services\AffiliateRates::tiers() as $lv)
                        <option value="{{ $lv['key'] }}">{{ $lv['name'] }} ({{ \App\Services\AffiliateRates::format($lv['rate']) }}%)</option>
                        @endforeach
                    </select>
                    <input type="text" name="locked_tier_note" class="form-input text-sm" maxlength="255" placeholder="Alasan (opsional), mis. kesepakatan kerja sama">
                    <button type="submit" class="btn btn-outline-primary w-full btn-sm">Kunci level</button>
                </form>
            @endif
        </div>
        @endif

        {{-- Commission Info — shows actual tier rates --}}
        <div class="mt-4 p-3 bg-green-50 dark:bg-green-900/20 rounded text-xs">
            <p class="font-semibold mb-2">💸 Sistem Komisi FAFGEN</p>
            @php
                $fmt = fn ($v) => \App\Services\AffiliateRates::format((float) $v);
                $levels = \App\Services\AffiliateRates::tiers();
            @endphp
            @if($affiliate->tier === 'distributor')
                <p>Komisi langsung <strong>{{ $fmt(\App\Services\AffiliateRates::distributorDirect()) }}%</strong> dari penjualan sendiri (tanpa minimum).</p>
                <p class="mt-1">Override dari affiliate bawahan, menurut level mereka:</p>
                <ul class="mt-1 space-y-0.5 pl-3">
                    @foreach($levels as $lv)
                    <li>• {{ $lv['name'] }} → <strong>{{ $fmt($lv['override']) }}%</strong></li>
                    @endforeach
                </ul>
            @else
                <p>Level otomatis dari total penjualan satu periode (angka dari Pengaturan Komisi):</p>
                <ul class="mt-1 space-y-0.5 pl-3">
                    @foreach($levels as $i => $lv)
                    @php $nextLv = $levels[$i + 1] ?? null; @endphp
                    <li>• {{ $lv['name'] }}
                        ({{ $i === 0 && $nextLv ? 'di bawah Rp ' . $fmt($nextLv['min_sales']) : ($nextLv ? 'Rp ' . $fmt($lv['min_sales']) . ' – di bawah Rp ' . $fmt($nextLv['min_sales']) : 'mulai Rp ' . $fmt($lv['min_sales'])) }})
                        → <strong>{{ $fmt($lv['rate']) }}%</strong></li>
                    @endforeach
                </ul>
                <p class="mt-1">Komisi dihitung dari HET × qty. Periode komisi 26 s/d 25, tutup buku tanggal 26. Level bisa naik atau turun tiap periode; hanya admin yang bisa menaikkan ke Distributor.</p>
            @endif
        </div>
    </div>

    <!-- Tree & Orders -->
    <div class="lg:col-span-2 space-y-6">

        <!-- Bawahan -->
        <div class="panel">
            <h5 class="font-semibold text-lg mb-4">Bawahan ({{ $descendants->count() }} member)</h5>
            @if($descendants->isNotEmpty())
            <div class="table-responsive">
                <table class="table-hover">
                    <thead><tr><th>Nama</th><th>Tier</th><th>Referral</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($descendants as $desc)
                        <tr>
                            <td>
                                <a href="{{ route('admin.affiliates.show', $desc) }}" class="font-medium text-primary hover:underline">{{ $desc->user->name }}</a>
                                <div class="text-xs text-gray-500">{{ $desc->user->email }}</div>
                            </td>
                            <td><span class="badge {{ $desc->tier === 'agent' ? 'bg-info' : 'bg-success' }}">{{ $desc->tier_label }}</span></td>
                            <td><code class="text-xs">{{ $desc->referral_code }}</code></td>
                            <td><span class="badge {{ $desc->status === 'active' ? 'bg-success' : 'bg-danger' }}">{{ statusLabel($desc->status) }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-gray-400 text-center py-4">{{ __('messages.no_children') }}</p>
            @endif
        </div>

        <!-- Orders via referral -->
        <div class="panel">
            <h5 class="font-semibold text-lg mb-4">Order via Referral ({{ $orders->count() }})</h5>
            @if($orders->isNotEmpty())
            <div class="table-responsive">
                <table class="table-hover">
                    <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Tanggal</th></tr></thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="text-primary font-medium">{{ $order->order_number }}</a></td>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ formatRupiah($order->total) }}</td>
                            <td><span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}">{{ $order->payment_status }}</span></td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-gray-400 text-center py-4">{{ __('messages.distributor_no_orders_via_referral') }}</p>
            @endif
        </div>
    </div>
</div>
@endsection
