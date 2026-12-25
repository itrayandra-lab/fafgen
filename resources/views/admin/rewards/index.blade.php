@extends('admin.layouts.app')
@section('title', 'Reward & Bonus')
@section('content')
<div class="space-y-5">

    {{-- Header --}}
    <div class="panel p-5">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h5 class="font-bold text-lg" style="color:#17140f;">🎁 Reward & Bonus</h5>
                <p class="text-sm text-gray-500 mt-1">Bonus untuk affiliate dengan penjualan terbaik.</p>
            </div>
            <span style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:20px;font-size:12px;font-weight:600;background:#f8f1de;color:#8a6620;">
                📅 Periode: {{ $currentPeriod }}
            </span>
        </div>
    </div>

    @if(session('success'))
    <div style="background:#d1fae5;border:1px solid #6ee7b7;padding:12px 16px;border-radius:10px;font-size:13px;color:#065f46;display:flex;align-items:center;gap:8px;">
        ✅ {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div style="background:#fee2e2;border:1px solid #fca5a5;padding:12px 16px;border-radius:10px;font-size:13px;color:#991b1b;display:flex;align-items:center;gap:8px;">
        ❌ {{ session('error') }}
    </div>
    @endif

    {{-- 🏆 3-Month Rolling Commission Leaderboard --}}
    @php $months = isset($leaderboard) && $leaderboard->isNotEmpty() ? $leaderboard->first()->months : 3; @endphp
    <div class="panel" style="border-radius:16px;overflow:hidden;">
        <div style="padding:16px 20px;border-bottom:1px solid #f3f4f6;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;background:linear-gradient(135deg,#8a6620,#a57c36);color:#fff;">
            <div>
                <div style="font-weight:700;font-size:15px;display:flex;align-items:center;gap:8px;">
                    🏆 Top Performer — Rolling {{ $months }} Bulan
                </div>
                <div style="font-size:11px;opacity:0.8;margin-top:2px;">Periode: {{ now()->subMonths($months)->format('M Y') }} – {{ now()->format('M Y') }}</div>
            </div>
            @if($topBonus > 0)
            <div style="background:rgba(255,255,255,0.2);padding:6px 14px;border-radius:20px;font-size:12px;font-weight:700;">
                🎁 Bonus Winner: {{ formatRupiah($topBonus) }}
            </div>
            @else
            <div style="background:rgba(255,255,255,0.15);padding:6px 14px;border-radius:20px;font-size:11px;font-weight:600;opacity:0.85;">
                ⏳ Bonus amount belum di-set — stay tuned!
            </div>
            @endif
        </div>

        <div style="padding:20px;">
            @if(isset($leaderboard) && $leaderboard->isNotEmpty())
            {{-- Winner highlight --}}
            @if($topPerformer)
            <div style="display:flex;align-items:center;gap:16px;padding:16px;background:linear-gradient(135deg,#fef3c7,#fffbeb);border:2px solid #f59e0b;border-radius:14px;margin-bottom:16px;">
                <div style="width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,#f59e0b,#e11d48);display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0;box-shadow:0 4px 12px rgba(245,158,11,0.4);">🥇</div>
                <div style="flex:1;">
                    <div style="font-weight:700;font-size:16px;color:#17140f;">{{ $topPerformer->name }}</div>
                    <div style="display:flex;align-items:center;gap:8px;margin-top:4px;">
                        <span style="display:inline-flex;padding:2px 8px;border-radius:4px;font-size:10px;font-weight:700;background:#f3e9cf;color:#8a6620;">{{ $topPerformer->tier === 'distributor' ? '🏆 Distributor' : ucfirst($topPerformer->agent_tier ?? 'Affiliate') }}</span>
                        <span style="font-size:11px;color:#9ca3af;">Total komisi {{ $months }} bulan</span>
                    </div>
                </div>
                <div style="text-align:right;">
                    <div style="font-size:22px;font-weight:800;color:#d97706;">{{ formatRupiah($topPerformer->total_commission) }}</div>
                    <div style="font-size:10px;color:#9ca3af;">Total Komisi</div>
                </div>
            </div>
            @endif

            {{-- Leaderboard table --}}
            <div style="font-size:11px;font-weight:600;color:#9ca3af;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;">Leaderboard ({{ $months }} Bulan)</div>
            <div style="display:flex;flex-direction:column;gap:6px;">
                @foreach($leaderboard->take(10) as $i => $aff)
                @php
                    $medals = ['', '🥇', '🥈', '🥉'];
                    $colors = ['#6b7280', '#f59e0b', '#9ca3af', '#cd7c2f', '#6b7280','#6b7280','#6b7280','#6b7280','#6b7280','#6b7280'];
                    $bgColors = ['', '#fffbeb', '#f9fafb', '#fffbeb', '#f9fafb','#f9fafb','#f9fafb','#f9fafb','#f9fafb','#f9fafb'];
                @endphp
                <div style="display:flex;align-items:center;gap:12px;padding:10px 12px;border-radius:10px;background:{{ $bgColors[$i] ?? '#f9fafb' }};border:1px solid #f3f4f6;">
                    <div style="width:24px;text-align:center;font-weight:700;font-size:13px;color:{{ $colors[$i] ?? '#6b7280' }};">{{ $medals[$i] ?? ($i + 1) }}</div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:13px;font-weight:600;color:#17140f;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $aff->name }}</div>
                        <div style="font-size:10px;color:#9ca3af;margin-top:1px;">{{ $aff->tier === 'distributor' ? 'Distributor' : ucfirst($aff->agent_tier ?? 'Growth') }}</div>
                    </div>
                    <div style="text-align:right;flex-shrink:0;">
                        <div style="font-size:13px;font-weight:700;color:#765717;">{{ formatRupiah($aff->total_commission) }}</div>
                        <div style="font-size:9px;color:#9ca3af;">{{ $months }} bulan</div>
                    </div>
                </div>
                @endforeach
            </div>
            @if($leaderboard->count() > 10)
            <div style="text-align:center;padding:8px;font-size:11px;color:#9ca3af;">+{{ $leaderboard->count() - 10 }} lainnya</div>
            @endif
            @else
            <div style="text-align:center;padding:24px 0;">
                <div style="font-size:36px;margin-bottom:8px;">📊</div>
                <div style="font-size:13px;color:#9ca3af;">{{ __('messages.no_3month_commission') }}</div>
                <a href="{{ route('admin.payout.index') }}" style="display:inline-block;margin-top:12px;padding:8px 20px;background:#8a6620;color:#fff;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;">Lihat Pencairan Komisi →</a>
            </div>
            @endif
        </div>
    </div>

    {{-- Reward Rules as Visual Cards --}}
    <div class="panel" style="border-radius:16px;">
        <div style="padding:16px 20px;border-bottom:1px solid #f3f4f6;display:flex;align-items:center;justify-content:space-between;">
            <span style="font-weight:700;font-size:15px;color:#17140f;display:flex;align-items:center;gap:8px;">🏆 Reward Rules — Bonus Penjualan</span>
            <span style="font-size:12px;color:#9ca3af;">{{ $rules->count() }} rules aktif</span>
        </div>
        <div style="padding:20px;">
            @if($rules->isNotEmpty())
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:14px;margin-bottom:20px;">
                @foreach($rules as $rule)
                <div style="border-radius:14px;padding:18px;border:1.5px solid {{ $rule->is_active ? '#e0e7ff' : '#fee2e2' }};background:{{ $rule->is_active ? '#fafbff' : '#fef2f2' }};position:relative;overflow:hidden;">
                    {{-- Status dot --}}
                    <div style="position:absolute;top:12px;right:12px;">
                        <span style="display:inline-flex;align-items:center;gap:4px;font-size:10px;font-weight:600;{{ $rule->is_active ? 'color:#a57c36;' : 'color:#ef4444;' }}">
                            ● {{ $rule->is_active ? 'Aktif' : 'Off' }}
                        </span>
                    </div>

                    {{-- Rule name --}}
                    <div style="font-weight:700;font-size:14px;color:#17140f;margin-bottom:8px;">{{ $rule->name }}</div>

                    {{-- Threshold (prominent) --}}
                    <div style="font-size:22px;font-weight:800;color:#4338ca;margin-bottom:10px;">
                        {{ formatRupiah($rule->threshold_amount) }}
                    </div>

                    {{-- Details --}}
                    <div style="display:flex;flex-wrap:wrap;gap:6px;">
                        <span style="display:inline-flex;align-items:center;padding:4px 8px;border-radius:6px;font-size:10px;font-weight:600;background:#e0e7ff;color:#4338ca;">
                            {{ ucfirst($rule->reward_type) }}
                        </span>
                        <span style="display:inline-flex;align-items:center;padding:4px 8px;border-radius:6px;font-size:10px;font-weight:600;background:#f8f1de;color:#765717;">
                            @if($rule->reward_type === 'fixed')
                                {{ formatRupiah($rule->fixed_value) }}
                            @else
                                {{ $rule->reward_rate }}%
                            @endif
                        </span>
                        @if($rule->max_value > 0)
                        <span style="display:inline-flex;align-items:center;padding:4px 8px;border-radius:6px;font-size:10px;font-weight:600;background:#fef3c7;color:#d97706;">
                            Max: {{ formatRupiah($rule->max_value) }}
                        </span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div style="text-align:center;padding:24px 0;">
                <div style="font-size:36px;margin-bottom:8px;">📋</div>
                <div style="font-size:13px;color:#9ca3af;">{{ __('messages.no_reward_rules') }}</div>
            </div>
            @endif

            {{-- Add Rule Form (inline card) --}}
            <div style="border-radius:14px;padding:18px;background:#f8f9fa;border:1.5px dashed #d1d5db;">
                <div style="font-weight:600;font-size:13px;color:#17140f;margin-bottom:4px;display:flex;align-items:center;gap:6px;">➕ Tambah Reward Rule Baru</div>
                <p style="font-size:11px;color:#9ca3af;margin-bottom:12px;">Bonus tambahan untuk affiliate yang mencapai target penjualan tertentu.</p>
                <form action="{{ route('admin.rewards.store-rule') }}" method="POST">
                    @csrf
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:10px;">
                        <div>
                            <label style="font-size:11px;font-weight:600;color:#374151;display:block;margin-bottom:3px;">Nama</label>
                            <input type="text" name="name" class="form-input" required placeholder="e.g. Starter" style="border-radius:8px;font-size:12px;">
                        </div>
                        <div>
                            <label style="font-size:11px;font-weight:600;color:#374151;display:block;margin-bottom:3px;">Threshold (Rp)</label>
                            <input type="number" name="threshold_amount" class="form-input" required placeholder="5000000" style="border-radius:8px;font-size:12px;">
                        </div>
                        <div>
                            <label style="font-size:11px;font-weight:600;color:#374151;display:block;margin-bottom:3px;">Tipe</label>
                            <select name="reward_type" class="form-select" style="border-radius:8px;font-size:12px;">
                                <option value="fixed">Fixed</option>
                                <option value="percentage">Percentage</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-size:11px;font-weight:600;color:#374151;display:block;margin-bottom:3px;">Fixed Value (Rp)</label>
                            <input type="number" name="fixed_value" class="form-input" placeholder="50000" value="0" style="border-radius:8px;font-size:12px;">
                        </div>
                        <div>
                            <label style="font-size:11px;font-weight:600;color:#374151;display:block;margin-bottom:3px;">Rate (%)</label>
                            <input type="number" step="0.01" name="reward_rate" class="form-input" placeholder="2" value="0" style="border-radius:8px;font-size:12px;">
                        </div>
                        <div>
                            <label style="font-size:11px;font-weight:600;color:#374151;display:block;margin-bottom:3px;">Max (Rp)</label>
                            <input type="number" name="max_value" class="form-input" placeholder="500000" value="0" style="border-radius:8px;font-size:12px;">
                        </div>
                    </div>
                    <div style="margin-top:12px;">
                        <button type="submit" class="btn btn-primary" style="border-radius:10px;padding:8px 20px;font-size:12px;">💾 Simpan Reward Rule</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Proses Reward Bulanan --}}
    <div class="panel" style="border-radius:16px;">
        <div style="padding:16px 20px;border-bottom:1px solid #f3f4f6;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
            <div>
                <span style="font-weight:700;font-size:15px;color:#17140f;display:flex;align-items:center;gap:8px;">🎁 Bonus Affiliate</span>
                <p style="font-size:11px;color:#9ca3af;margin-top:2px;">Klik "Proses Reward" untuk generate bonus berdasarkan reward rules yang aktif.</p>
            </div>
            <form action="{{ route('admin.rewards.process') }}" method="POST" onsubmit="return confirm('Proses reward untuk semua affiliate yang eligible bulan ini?')" style="margin:0;">
                @csrf
                <button type="submit" class="btn btn-success" style="border-radius:10px;padding:8px 18px;font-size:12px;">🎁 Hitung Bonus</button>
            </form>
        </div>
        <div style="padding:20px;">
            {{-- Affiliates dengan Penjualan Bulan Ini (menunggu proses reward) --}}
            @if($eligible->isNotEmpty())
            <div style="margin-bottom:16px;">
                <div style="font-size:12px;font-weight:600;color:#6b7280;margin-bottom:10px;text-transform:uppercase;letter-spacing:0.5px;display:flex;align-items:center;gap:8px;">
                    💰 Affiliate dengan Penjualan Bulan Ini
                    <span style="background:#f3f4f6;color:#374151;font-size:10px;font-weight:700;padding:2px 8px;border-radius:10px;">{{ $eligible->count() }}</span>
                </div>
                <p style="font-size:11px;color:#9ca3af;margin-bottom:10px;">Affiliate yang punya penjualan bulan ini (menunggu diproses via "Proses Reward")</p>
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:10px;">
                    @foreach($eligible->take(10) as $aff)
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 14px;border-radius:10px;background:#f8f9fa;border:1px solid #e5e7eb;">
                        <div style="display:flex;align-items:center;gap:8px;">
                            @php $affColors = ['#6366f1','#ec4899','#f59e0b','#a57c36','#a57c36','#a57c36']; @endphp
                            <div style="width:28px;height:28px;border-radius:50%;background:{{ $affColors[$loop->index % count($affColors)] }};display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:11px;">
                                {{ strtoupper(substr($aff->user->name, 0, 1)) }}
                            </div>
                            <span style="font-size:12px;font-weight:600;color:#17140f;">{{ $aff->user->name }}</span>
                        </div>
                        <div style="text-align:right;">
                            <div style="font-size:11px;font-weight:700;color:#765717;">{{ formatRupiah($aff->monthly_valid_sales) }}</div>
                            <span style="display:inline-flex;align-items:center;padding:2px 6px;border-radius:4px;font-size:9px;font-weight:700;background:#d1fae5;color:#765717;">✓ Aktif</span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @if($eligible->count() > 10)
                <div style="margin-top:8px;font-size:11px;color:#9ca3af;">+{{ $eligible->count() - 10 }} affiliate lainnya</div>
                @endif
            </div>
            @else
            <div style="text-align:center;padding:20px 0;margin-bottom:16px;">
                <div style="font-size:28px;margin-bottom:6px;">📊</div>
                <div style="font-size:12px;color:#9ca3af;">{{ __('messages.no_affiliate_sales') }}</div>
            </div>
            @endif

            {{-- Tabel Reward yang Sudah Diproses --}}
            @if($ledger->isNotEmpty())
            <div style="border-top:1px solid #f3f4f6;padding-top:16px;">
                <div style="font-size:12px;font-weight:600;color:#6b7280;margin-bottom:10px;text-transform:uppercase;letter-spacing:0.5px;display:flex;align-items:center;gap:8px;">
                    📋 Reward yang Sudah Diproses — {{ $currentPeriod }}
                    <span style="background:#dbeafe;color:#765717;font-size:10px;font-weight:700;padding:2px 8px;border-radius:10px;">{{ $ledger->count() }}</span>
                </div>
                <div class="table-responsive">
                    <table class="table-hover">
                        <thead>
                            <tr>
                                <th>Affiliate</th>
                                <th>Penjualan</th>
                                <th>Rule</th>
                                <th>Reward</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ledger as $entry)
                            <tr>
                                <td>
                                    <span style="font-weight:600;font-size:13px;">{{ $entry->affiliate?->user?->name ?? '-' }}</span>
                                    <div style="font-size:11px;color:#9ca3af;">{{ $entry->affiliate?->tier_label ?? '' }}</div>
                                </td>
                                <td style="font-size:12px;">{{ formatRupiah($entry->sales_amount) }}</td>
                                <td><span style="font-size:11px;padding:3px 8px;border-radius:6px;background:#f3f4f6;">{{ $entry->rewardRule?->name ?? '-' }}</span></td>
                                <td style="font-weight:700;color:#765717;font-size:13px;">{{ formatRupiah($entry->reward_value) }}</td>
                                <td>
                                    @php
                                        $colors = ['pending' => 'background:#fef3c7;color:#d97706;', 'approved' => 'background:#dbeafe;color:#765717;', 'issued' => 'background:#d1fae5;color:#765717;', 'void' => 'background:#fee2e2;color:#dc2626;'];
                                    @endphp
                                    <span style="display:inline-flex;padding:3px 10px;border-radius:12px;font-size:10px;font-weight:700;{{ $colors[$entry->status] ?? 'background:#f3f4f6;color:#374151;' }}">
                                        {{ statusLabel($entry->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if(in_array($entry->status, ['pending', 'approved']))
                                    <form action="{{ route('admin.rewards.approve', $entry) }}" method="POST" style="margin:0;">
                                        @csrf
                                        <button class="btn btn-outline-success btn-xs" style="border-radius:8px;font-size:11px;">
                                            {{ $entry->status === 'pending' ? '✓ Approve' : '💰 Issue' }}
                                        </button>
                                    </form>
                                    @else
                                    <span style="font-size:11px;color:#9ca3af;">{{ $entry->issued_at?->format('d M Y') ?? '-' }}</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @else
            <div style="border-top:1px solid #f3f4f6;padding-top:16px;text-align:center;">
                <div style="font-size:28px;margin-bottom:6px;">🎁</div>
                <div style="font-size:12px;color:#9ca3af;">{{ __('messages.no_processed_rewards') }}</div>
                <div style="font-size:11px;color:#9ca3af;margin-top:4px;">Pastikan ada reward rules aktif, lalu klik "Proses Reward".</div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
