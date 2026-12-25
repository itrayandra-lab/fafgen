<?php

namespace App\Http\Controllers\Auth;

use App\Models\User\User;
use App\Services\ModeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;

class AuthController extends \App\Http\Controllers\Controller
{
    public function __construct(
        protected ModeService $modeService
    ) {}

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        $login    = $request->input('login');
        $password = $request->input('password');
        $isEmail  = filter_var($login, FILTER_VALIDATE_EMAIL);

        foreach ($this->throttleKeys($request, $login) as $key => $max) {
            if (RateLimiter::tooManyAttempts($key, $max)) {
                return back()->withErrors([
                    'login' => 'Terlalu banyak percobaan masuk. Coba lagi dalam ' . RateLimiter::availableIn($key) . ' detik.',
                ])->onlyInput('login');
            }
        }

        // ─── CARA 1: Auth::attempt() via email ───────────────────────────
        if ($isEmail) {
            if (Auth::attempt(['email' => $login, 'password' => $password], $request->boolean('remember'))) {
                return $this->handlePostLogin($request, Auth::user());
            }
        }

        // ─── CARA 2: Username biasa ATAU NIK karyawan yang sudah terhubung ke akun ──
        // Password yang dibuat karyawan di toko harus tetap bisa dipakai dengan NIK. Dulu NIK hanya dicek ke ERP,
        // jadi password baru ditolak dan karyawan terpaksa memakai password bawaan ERP lagi.
        if (!$isEmail) {
            $candidates = collect([
                User::where('username', $login)->first(),
                User::where('erp_employee_id', $login)->first(),
            ])->filter()->unique('id');

            foreach ($candidates as $candidate) {
                if ($candidate->password && Hash::check($password, $candidate->password)) {
                    Auth::login($candidate, $request->boolean('remember'));
                    return $this->handlePostLogin($request, Auth::user());
                }
            }
            // Karyawan yang sudah mengganti passwordnya sendiri hanya boleh masuk dengan password toko.
            // Password bawaan ERP (template) tidak boleh lagi menembus akun itu; lupa password → reset admin.
            $alreadyChanged = $candidates->contains(
                fn ($u) => $u->erp_employee_id && !$u->must_change_password
            );
            if ($alreadyChanged) {
                return $this->loginFailed($request, $login, 'Username atau password salah.');
            }
            // Belum pernah ganti password: lanjut ke ERP (password bawaan karyawan), jangan langsung ditolak
        }

        // ─── CARA 3: Employee via ERP API ────────────────────────────────
        // Cek ERP hanya kalau login field BUKAN email valid
        // (employee_id seperti "25137" bukan email)
        if (!$isEmail) {
            $erpService = app(\App\Services\ErpService::class);
            $erpData = $erpService->verifyEmployee(
                $login,          // employee_id (username)
                $password,       // security credential
                $request->ip()    // client IP
            );

            if ($erpData) {
                // API success — auto-provision + login
                $user = $erpService->autoProvisionEmployee($erpData, $password, $request->ip());
                Auth::login($user);
                $request->session()->regenerate();
                return $this->handlePostLogin($request, $user);
            }
        }

        // ─── Akun yang mendaftar lewat Google tidak punya password yang diketahui pemiliknya ──
        // Beri petunjuk yang jelas, jangan hanya "password salah" yang membingungkan pengguna awam.
        if ($isEmail) {
            $googleOnly = User::whereRaw('LOWER(email) = ?', [strtolower($login)])->first();
            if ($googleOnly && $googleOnly->isGoogleOnly()) {
                return $this->loginFailed($request, $login, 'Akun ini terdaftar lewat Google. Silakan klik tombol "Masuk dengan Google" untuk masuk.');
            }
        }

        // ─── GAGAL: tidak ditemukan di DB maupun ERP ─────────────────────
        return $this->loginFailed($request, $login, 'Username atau password salah.');
    }

    /** Batas percobaan gagal: per IP+login (5) dan per IP (20), masing-masing per menit. */
    private function throttleKeys(Request $request, string $login): array
    {
        $ip = $request->ip();

        return [
            'login:' . $ip . '|' . mb_strtolower($login) => 5,
            'login:' . $ip => 20,
        ];
    }

    private function loginFailed(Request $request, string $login, string $message): \Illuminate\Http\RedirectResponse
    {
        foreach ($this->throttleKeys($request, $login) as $key => $max) {
            RateLimiter::hit($key, 60);
        }

        return back()->withErrors(['login' => $message])->onlyInput('login');
    }

    /**
     * Handle redirect + session setup SETELAH login berhasil.
     * Dipakai oleh semua cara login (email, username, ERP).
     */
    private function handlePostLogin(Request $request, User $user): \Illuminate\Http\RedirectResponse
    {
        $request->session()->regenerate();

        // Atribusi referral (sesi + cookie 30 hari) sengaja DIPERTAHANKAN saat login: checkout mewajibkan login,
        // jadi menghapusnya di sini membuat penjualan lewat link affiliate tidak pernah tercatat.
        $request->session()->forget('affiliate_indicator_dismissed');

        // Admin / super_admin → admin dashboard
        if ($user->role === 'admin' || $user->role === 'super_admin') {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Selamat datang, ' . $user->name . '!');
        }

        // ─── ERP Login: Wajib Ganti Password ────────────────────────────────
        // Semua user yang login via ERP (employee/customer/affiliate/dropshipper)
        // dan belum pernah ganti password → redirect /profil
        // Jika sudah pernah ganti (must_change_password = false) → alur normal
        if ($user->erp_employee_id && $user->must_change_password) {
            // ✅ SET active_mode SEKARANG — agar diskon employee langsung aktif di /profil
            $user->update(['active_mode' => 'employee']);
            $request->session()->put('active_mode', 'employee');
            // Merge cart juga agar harga diskon masuk ke cart
            $this->mergeSessionCart();

            return redirect()->route('profile.index')
                ->with('warning', 'Halo ' . $user->name . '! Password default Anda belum diubah. Silakan ganti password untuk keamanan akun Anda.');
        }

        // Merge session cart into DB cart
        $this->mergeSessionCart();

        // Mode awal ditentukan satu aturan yang sama untuk semua cara login (lihat ModeService::settleLoginMode)
        return $this->modeService->redirectAfterLogin($user, 'Selamat datang, ' . $user->name . '!');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:users,email',
            'phone' => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    $cleanPhone = preg_replace('/[^0-9]/', '', $value);
                    if ($cleanPhone) {
                        $exists = User::where('phone', $cleanPhone)->exists();
                        if ($exists) {
                            $fail('No. WhatsApp ini sudah terdaftar di akun lain.');
                        }
                    }
                },
            ],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // Auto-generate username dari name (slug + random 2 digit)
        $baseUsername = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $request->name));
        if (empty($baseUsername)) $baseUsername = 'user';
        $username = $baseUsername . rand(10, 99);
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . rand(10, 99);
        }

        // Customer register via /daftar - role = 'customer'
        $user = User::create([
            'name' => $request->name,
            'username' => $username,
            'email' => $request->email ?: null,
            'phone' => $request->phone ? preg_replace('/[^0-9]/', '', $request->phone) : null,
            'password' => Hash::make($request->password),
            'role' => 'customer',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $this->mergeSessionCart();

        return redirect()->route('shop.index')
            ->with('success', 'Akun berhasil dibuat. Selamat datang, ' . $user->name . '!');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user?->role === 'admin';

        // Reset mode to customer on logout
        if ($user) {
            $this->modeService->resetToCustomer($user);
        }

        // Bersihkan session referral secara eksplisit agar banner tidak muncul
        // setelah logout (cookie referral tetap ada tapi session sudah bersih)
        $request->session()->forget([
            'referral_code',
            'referral_affiliate_id',
            'referral_distributor_id',
            'referral_type',
            'affiliate_indicator_dismissed',
        ]);

        // Hapus cookie referral agar tidak me-referens ke user sebelumnya
        cookie()->queue(cookie()->forget('ref'));

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($isAdmin) {
            return redirect('/admin/login')
                ->with('success', __('messages.auth_logged_out'));
        }

        return redirect('/login')
            ->with('success', 'Anda telah berhasil keluar.');
    }

    public function showAdminLogin()
    {
        // Redirect to unified login
        return redirect('/login');
    }

    public function adminLogin(Request $request)
    {
        // Use unified login
        return $this->login($request);
    }

    private function mergeSessionCart(): void
    {
        $sessionCart = session()->get('cart', []);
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
                    'cart_id' => $cart->id,
                    'product_id' => $data['product_id'],
                    'quantity' => $data['quantity'],
                ]);
            }
        }

        session()->forget('cart');
    }
}
