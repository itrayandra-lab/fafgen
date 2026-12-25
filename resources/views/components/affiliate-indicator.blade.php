{{--
    Affiliate Indicator Floating Badge

    PRIORITY:
    1. User LOGGED IN + punya profile affiliate/distributor → tampilkan info user login
    2. User LOGGED IN + dropshipper/employee/customer (tanpa profile aktif) → no banner
    3. Guest + ada session referral dari link → tampilkan dari session
    4. Guest + tanpa session → no banner

    Banner = info user yang sedang login SAAT INI, bukan cookie/link browsing sebelumnya.
--}}

{{-- PRIORITY 1: User logged in with active profile --}}
@php
$referrerName = null;
$referrerTier = null;
$referrerType = null;

if (auth()->check()) {
    $user = auth()->user();
    // Pakai session active_mode (dari AuthController) sebagai primary,
    // fallback ke user->active_mode (dari DB) jika session belum sync
    $activeMode = session('active_mode') ?? $user->active_mode;

    if ($activeMode === 'distributor' && $user->distributor) {
        $referrerName = $user->name;
        $referrerTier = 'FAFGEN Distributor';
        $referrerType = 'distributor';
    } elseif ($activeMode === 'affiliate' && $user->affiliate) {
        $referrerName = $user->name;
        $referrerTier = 'FAFGEN Affiliate';
        $referrerType = 'affiliate';
    }
} elseif (session('referral_code') && !session('affiliate_indicator_dismissed')) {
    $referralType = session('referral_type');
    if ($referralType === 'distributor') {
        $referrer = \App\Models\Distributor\Distributor::find(session('referral_distributor_id'));
        if ($referrer) {
            $referrerName = $referrer->user->name ?? 'Distributor';
            $referrerTier = 'FAFGEN Distributor';
        }
    } elseif ($referralType === 'affiliate') {
        $referrer = \App\Models\Affiliate\Affiliate::find(session('referral_affiliate_id'));
        if ($referrer) {
            $referrerName = $referrer->user->name ?? 'Affiliate';
            $referrerTier = 'FAFGEN Affiliate';
        }
    } else {
        $referrer = \App\Models\Distributor\Distributor::where('referral_code', session('referral_code'))->active()->first();
        if ($referrer) {
            $referrerName = $referrer->user->name ?? 'Distributor';
            $referrerTier = 'FAFGEN Distributor';
        } else {
            $referrer = \App\Models\Affiliate\Affiliate::where('referral_code', session('referral_code'))->active()->first();
            if ($referrer) {
                $referrerName = $referrer->user->name ?? 'Affiliate';
                $referrerTier = 'FAFGEN Affiliate';
            }
        }
    }
}
@endphp

@if($referrerName)
<style>
.affiliate-indicator {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9998;
    max-width: 280px;
    background: linear-gradient(135deg, #17140f 0%, #16213e 100%);
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.25);
    padding: 16px 20px;
    color: white;
    font-family: 'Poppins', sans-serif;
    animation: slideInUp 0.4s ease-out;
}
@keyframes slideInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.affiliate-indicator .close-btn {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(255,255,255,0.1);
    border: none;
    color: rgba(255,255,255,0.6);
    width: 24px;
    height: 24px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}
.affiliate-indicator .close-btn:hover {
    background: rgba(255,255,255,0.2);
    color: white;
}
.affiliate-indicator .badge {
    display: inline-block;
    background: #cfa95e;
    color: #17140f;
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    padding: 3px 8px;
    border-radius: 4px;
    margin-bottom: 8px;
}
.affiliate-indicator .name {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 2px;
    color: #fff;
}
.affiliate-indicator .tier {
    font-size: 12px;
    opacity: 0.8;
    margin-bottom: 6px;
}
.affiliate-indicator .message {
    font-size: 11px;
    opacity: 0.6;
    font-style: italic;
}
@media (max-width: 480px) {
    .affiliate-indicator {
        left: 20px;
        right: 20px;
        bottom: 80px;
        max-width: none;
    }
}
</style>

<div class="affiliate-indicator" id="affiliateIndicator">
    <button type="button" class="close-btn" onclick="dismissAffiliateIndicator()">
        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 6L6 18M6 6l12 12"/>
        </svg>
    </button>
    <div class="badge">{{ __('messages.featured_recommendation') }}</div>
    <div class="name">{{ $referrerName }}</div>
    <div class="tier">{{ $referrerTier }}</div>
    <div class="message">{{ __('messages.affiliate_shopping_support') }}</div>
</div>

<script>
function dismissAffiliateIndicator() {
    var el = document.getElementById('affiliateIndicator');
    el.style.opacity = '0';
    el.style.transform = 'translateY(10px)';
    el.style.transition = 'all 0.3s ease';
    setTimeout(function() {
        fetch('/api/dismiss-affiliate-indicator', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        });
        el.style.display = 'none';
    }, 300);
}
setTimeout(function() {
    var el = document.getElementById('affiliateIndicator');
    if (el && el.style.display !== 'none') {
        el.style.opacity = '0';
        el.style.transform = 'translateY(10px)';
        el.style.transition = 'all 0.5s ease';
        setTimeout(function() {
            if (el) el.style.display = 'none';
        }, 500);
    }
}, 8000);
</script>
@endif
