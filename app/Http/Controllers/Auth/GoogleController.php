<?php

namespace App\Http\Controllers\Auth;

use App\Services\GoogleAccountService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends \App\Http\Controllers\Controller
{
    public function redirect(Request $request)
    {
        // Check if coming from affiliate registration
        $wantsAffiliate = session('wants_affiliate_register', false);

        // Check if coming from dropshipper registration (via URL ?ref=dropship)
        if ($request->query('ref') === 'dropship' && feature('dropship')) {
            session(['wants_dropshipper_register' => true]);
        }

        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Google sudah memverifikasi email: tanpa kode tambahan. Akun lama dengan email sama dihubungkan,
            // akun baru dibuat otomatis (lihat GoogleAccountService).
            [$user, $isNewUser] = app(GoogleAccountService::class)->resolve(
                (string) $googleUser->id,
                $googleUser->email,
                filter_var($googleUser->user['email_verified'] ?? $googleUser->user['verified_email'] ?? false, FILTER_VALIDATE_BOOLEAN),
                $googleUser->name,
                $googleUser->avatar
            );

            Auth::login($user, true);
            $request->session()->regenerate();

            // ── Affiliate Registration via Google OAuth ──────────────────────────────────
            // Jika user baru (dari link affiliate) dan belum punya phone, redirect ke form phone
            if ($isNewUser && session('wants_affiliate_register')) {
                session()->forget('wants_affiliate_register');
                // Redirect ke form affiliate dengan phone required
                $inviteCode = session('referral_code');
                return redirect()->route('partner.affiliate.register.form', [
                    'invite' => $inviteCode,
                    'google_register' => 1,
                ])->with('info', 'Lengkapi No. WhatsApp untuk menjadi affiliate.');
            }

            // ── Dropshipper Registration via Google OAuth ─────────────────────────────
            // Jika user baru (dari link dropshipper) dan belum punya phone, redirect ke form dropshipper
            if ($isNewUser && session('wants_dropshipper_register') && feature('dropship')) {
                session()->forget('wants_dropshipper_register');
                // Redirect ke form dropshipper dengan phone required
                return redirect()->route('dropship.register.form', [
                    'google_register' => 1,
                ])->with('info', 'Lengkapi No. WhatsApp untuk menjadi Dropshipper.');
            }

            // Merge cart
            $this->mergeSessionCart($request->session());

            // Atribusi referral (sesi + cookie 30 hari) dipertahankan saat login supaya penjualan lewat link tetap tercatat.
            $request->session()->forget('affiliate_indicator_dismissed');

            // Admin → admin dashboard
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            // Mode awal: aturan yang sama dengan login email/NIK (ModeService::settleLoginMode).
            // Dulu role "employee" memaksa mode karyawan, sehingga diskon terbawa sebelum pengguna memilih mode.
            return app(\App\Services\ModeService::class)
                ->redirectAfterLogin($user, __('messages.auth_google_login_success'));

        } catch (\DomainException $e) {
            // Pesan sengaja dibuat untuk pengguna (mis. email Google belum terverifikasi)
            return redirect('/login')->with('error', $e->getMessage());
        } catch (\Exception $e) {
            \Log::warning('Login Google gagal', ['error' => $e->getMessage()]);

            return redirect('/login')
                ->with('error', __('messages.auth_google_login_failed'));
        }
    }

    private function mergeSessionCart($session): void
    {
        $sessionCart = $session->get('cart', []);
        if (empty($sessionCart)) return;

        $cart = \App\Models\Ecommerce\Cart::firstOrCreate(['user_id' => Auth::id()]);

        foreach ($sessionCart as $data) {
            $existing = \App\Models\Ecommerce\CartItem::where('cart_id', $cart->id)
                ->where('product_id', $data['product_id'])
                ->first();
            if ($existing) {
                $existing->increment('quantity', $data['quantity']);
            } else {
                \App\Models\Ecommerce\CartItem::create([
                    'cart_id'    => $cart->id,
                    'product_id' => $data['product_id'],
                    'quantity'   => $data['quantity'],
                ]);
            }
        }

        $session->forget('cart');
    }
}
