<?php

namespace App\Http\Controllers\Affiliate;

use App\Models\Affiliate\Affiliate;
use App\Models\Distributor\Distributor;
use App\Models\User\User;
use App\Services\AffiliateRates;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * Pendaftaran affiliate.
 *
 * Jalur masuk tim distributor HANYA lewat link undangan (/invite/{kode}); klik link belanja distributor tidak
 * membuat seseorang masuk timnya. Tanpa undangan, affiliate baru otomatis di bawah distributor internal FAFGEN
 * (untuk pencatatan; FAFGEN tidak mendapat payout). Distributor internal tidak punya kode undangan.
 */
class AffiliateRegistrationController extends \App\Http\Controllers\Controller
{
    private const INVITE_COOKIE = 'invite';
    private const INVITE_COOKIE_MINUTES = 60 * 24 * 30;

    // ─── Link undangan distributor: /invite/{kode} ───

    public function invite(Request $request, string $code)
    {
        $distributor = Distributor::findInvitable($code);

        if (!$distributor) {
            // Kode tidak dikenal / tidak aktif / distributor internal: tetap bisa daftar, tanpa atasan khusus.
            $request->session()->forget('invite_code');

            return redirect()->route('partner.affiliate.register')
                ->with('info', 'Link undangan ini tidak berlaku. Kamu tetap bisa mendaftar sebagai FAFGEN Affiliate.');
        }

        // Ingat undangan sampai pendaftaran selesai (sesi + cookie 30 hari), supaya tetap berlaku
        // meski calon anggota baru mendaftar beberapa hari kemudian.
        $request->session()->put('invite_code', $distributor->referral_code);
        cookie()->queue(self::INVITE_COOKIE, $distributor->referral_code, self::INVITE_COOKIE_MINUTES);

        return redirect()->route('partner.affiliate.register', ['invite' => $distributor->referral_code]);
    }

    // ─── Public affiliate registration (no auth needed) ───

    public function show(Request $request)
    {
        [$inviteCode, $distributor] = $this->resolveInvite($request);
        $referredBy = $distributor?->user?->name;
        $userData = $this->userData();

        return view('auth.affiliate.register', compact('inviteCode', 'referredBy', 'userData'));
    }

    public function showForm(Request $request)
    {
        [$inviteCode, $distributor] = $this->resolveInvite($request);
        $referredBy = $distributor?->user?->name;
        $userData = $this->userData();

        return view('auth.affiliate.register-form', compact('inviteCode', 'referredBy', 'distributor', 'userData'));
    }

    /**
     * Kode undangan yang berlaku: dari form/URL, kalau tidak ada dari link undangan yang pernah dibuka (sesi/cookie).
     *
     * @return array{0: ?string, 1: ?Distributor} [kode, distributor pengundang atau null]
     */
    private function resolveInvite(Request $request): array
    {
        foreach ([$request->input('invite'), $request->query('invite'), session('invite_code'), $request->cookie(self::INVITE_COOKIE)] as $candidate) {
            if (!is_string($candidate) || trim($candidate) === '') {
                continue;
            }
            $distributor = Distributor::findInvitable($candidate);
            if ($distributor) {
                return [$distributor->referral_code, $distributor];
            }
        }

        return [null, null];
    }

    private function userData(): ?array
    {
        if (!auth()->check()) {
            return null;
        }
        $user = auth()->user();

        return ['name' => $user->name, 'email' => $user->email, 'phone' => $user->phone ?? ''];
    }

    /** 0812..., +62812..., 62812..., 812... -> 62812... agar satu nomor tidak terdaftar dua kali. */
    private static function normalizePhone(?string $value): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $value);
        if ($digits === '') {
            return '';
        }
        if (str_starts_with($digits, '62')) {
            return $digits;
        }
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return '62' . $digits;
    }

    public function register(Request $request)
    {
        // Cek apakah user sudah login (registrasi affiliate dari akun yang sudah ada)
        $isLoggedIn = auth()->check();
        $user = $isLoggedIn ? auth()->user() : null;

        // Sudah terdaftar sebagai affiliate: jangan buat baris kedua
        if ($user && $user->affiliate) {
            return redirect()->route('affiliate.dashboard')
                ->with('info', 'Kamu sudah terdaftar sebagai ' . $user->affiliate->tier_label);
        }

        $rules = [];

        // Validasi untuk user BARU (belum login)
        if (!$isLoggedIn) {
            $rules['name'] = 'required|string|max:255';
            $rules['email'] = 'required|email|unique:users,email';
            $rules['password'] = ['required', 'string', Password::min(8), 'confirmed'];
        }

        // Phone WAJIB untuk semua (affiliate require phone)
        $rules['phone'] = [
            'required',
            'string',
            'max:20',
            function ($attribute, $value, $fail) use ($user) {
                $cleanPhone = self::normalizePhone($value);
                if ($cleanPhone) {
                    // Cek format baru (62...) dan format lama yang mungkin tersimpan (0...)
                    $variants = [$cleanPhone, '0' . substr($cleanPhone, 2)];
                    $exists = User::whereIn('phone', $variants)
                        ->when($user, fn ($q) => $q->where('id', '!=', $user->id))
                        ->exists();
                    if ($exists) {
                        $fail('No. WhatsApp ini sudah terdaftar di akun lain.');
                    }
                }
            },
        ];

        $request->validate($rules);

        // Kode undangan yang diisi tetapi tidak berlaku: beri tahu, jangan diam-diam masuk tim lain
        if ($request->filled('invite') && !Distributor::findInvitable($request->input('invite'))) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'invite' => 'Kode undangan tidak ditemukan atau sudah tidak berlaku. Periksa lagi, atau kosongkan jika kamu tidak diajak Distributor.',
            ]);
        }

        // Normalize phone (08xx / +62xx / 62xx -> 62xx)
        $phone = self::normalizePhone($request->phone);

        // Jika belum login, buat user baru
        if (!$isLoggedIn) {
            // Auto-generate username dari name (slug + random 2 digit)
            $baseUsername = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $request->name));
            if (empty($baseUsername)) $baseUsername = 'user';
            $username = $baseUsername . rand(10, 99);
            while (User::where('username', $username)->exists()) {
                $username = $baseUsername . rand(10, 99);
            }

            // Pendaftaran lewat form selalu memakai password yang diisi pengguna. Pengguna Google sudah login
            // (dibuat oleh GoogleAccountService) sehingga tidak melewati cabang ini.
            $user = User::create([
                'name'     => $request->name,
                'username' => $username,
                'email'    => $request->email ?: null,
                'password' => Hash::make($request->password),
                'phone'    => $phone,
                'role'     => 'user',
            ]);
        } else {
            $user->update([
                'phone' => $phone,
            ]);
        }

        [, $inviter] = $this->resolveInvite($request);
        $parentDistributor = $this->enroll($user, $request->name ?: $user->name, $inviter);

        if (!$isLoggedIn) {
            auth()->login($user);
            $request->session()->regenerate();
        }

        return $this->afterEnroll($parentDistributor);
    }

    // ─── Join Affiliate (existing users) — redirect to intro landing page ───
    // User klik "Gabung Affiliate" → dilempar ke halaman pengenalan keunggulan affiliate
    // Baru auto jadi affiliate saat user klik "Mulai Sekarang" di halaman tsb

    public function joinAffiliate()
    {
        // Redirect ke halaman pengenalan keunggulan affiliate
        return redirect()->route('partner.affiliate.register');
    }

    // ─── 1-Click Join (logged-in users from landing page) ───
    // Called when a logged-in user clicks "Mulai Sekarang" on /partner/daftar
    // Creates affiliate immediately and redirects to dashboard

    public function joinNow(Request $request)
    {
        $user = auth()->user();

        if ($user->affiliate) {
            return redirect()->route('affiliate.dashboard')
                ->with('info', 'Kamu sudah terdaftar sebagai ' . $user->affiliate->tier_label);
        }

        [, $inviter] = $this->resolveInvite($request);
        $parentDistributor = $this->enroll($user, $user->name, $inviter);

        return $this->afterEnroll($parentDistributor);
    }

    /**
     * Buat baris affiliate di bawah distributor pengundang, atau di bawah distributor internal FAFGEN bila tidak ada undangan.
     * distributor_id dan parent_id sama-sama diisi: override distributor dihitung lewat parent_id.
     */
    private function enroll(User $user, string $name, ?Distributor $inviter): ?Distributor
    {
        $parentDistributor = $inviter ?? Distributor::getDefaultDistributor();
        $parentAffiliate = $parentDistributor ? Affiliate::where('user_id', $parentDistributor->user_id)->first() : null;
        // FAFGEN: mitra yang tautannya dipakai menjadi upline langsung
        if (! $inviter && \App\Services\Fafra\Plan::enabled() && ($sponsorId = session('referral_affiliate_id'))) {
            $parentAffiliate = Affiliate::active()->find($sponsorId) ?? $parentAffiliate;
        }
        $level = AffiliateRates::startLevel();

        Affiliate::create([
            'user_id'             => $user->id,
            'distributor_id'      => $parentDistributor?->id,
            'parent_id'           => $parentAffiliate?->id,
            'tier'                => 'affiliate',
            'agent_tier'          => $level,
            'referral_code'       => Affiliate::generateReferralCode($name),
            'channel'             => $inviter ? $inviter->channel : 'raylife',
            'discount_percent'    => 0,
            'commission_rate'     => AffiliateRates::affiliateRate($level),
            'monthly_valid_sales' => 0,
            'status'              => 'active',
            'verification_status' => Affiliate::VERIFICATION_PENDING,
        ]);

        // Aktifkan mode affiliate agar tautan dashboard langsung muncul (sama seperti saat login)
        $user->update(['active_mode' => 'affiliate']);

        // Undangan sudah dipakai
        session()->forget(['invite_code']);
        cookie()->queue(cookie()->forget(self::INVITE_COOKIE));

        return $inviter;
    }

    private function afterEnroll(?Distributor $inviter)
    {
        $parentName = $inviter ? " di bawah {$inviter->user->name}" : '';

        // Langsung ke dashboard affiliate (mode sudah aktif): link referral dan panduan ada di sana
        return redirect()->route('affiliate.dashboard')
            ->with('success', "Selamat! Kamu sekarang FAFGEN Affiliate{$parentName}. " . AffiliateRates::summary() . ' Link referral kamu sudah aktif di bawah.');
    }
}
