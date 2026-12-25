<?php

namespace App\Http\Controllers\Dropship;

use App\Http\Controllers\Controller;
use App\Models\Dropship\Dropshipper;
use App\Models\User\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DropshipAuthController extends Controller
{
    /**
     * Show landing page (like affiliate /partner/daftar)
     */
    public function showLanding()
    {
        return view('auth.dropship.register');
    }

    /**
     * Show beautiful register form page (like affiliate /partner/daftar/mulai)
     */
    public function showRegisterFormPage(Request $request)
    {
        // Jika user sudah login, pass data user ke view (untuk pre-fill)
        $userData = null;
        if (auth()->check()) {
            $user = auth()->user();
            $userData = [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '',
            ];
        }

        $googleRegister = $request->query('google_register');

        return view('dropship.auth.register-form', compact('userData', 'googleRegister'));
    }

    /**
     * Process registration from beautiful form (multiple platforms)
     * NOTE: Setelah register, user auto login dan redirect ke dropship dashboard
     */
    public function registerSubmit(Request $request)
    {
        $validPlatforms = array_keys(Dropshipper::PLATFORM_LABELS);

        $rules = [
            'store_name' => 'required|string|max:255',
            'platforms' => 'required|array|min:1',
            'platforms.*' => 'required|string|in:' . implode(',', $validPlatforms),
        ];

        // Jika belum login, perlu data user
        if (!Auth::check()) {
            $rules['name'] = 'required|string|max:255';
            $rules['email'] = 'nullable|email|unique:users,email';
            $rules['phone'] = 'required|string|unique:users,phone';
            $rules['password'] = 'required|string|min:8|confirmed';
        } else {
            // User sudah login — phone wajib untuk dropshipper
            $user = Auth::user();
            $rules['phone'] = [
                'required',
                'string',
                'max:20',
                function ($attribute, $value, $fail) use ($user) {
                    $cleanPhone = preg_replace('/[^0-9]/', '', $value);
                    if ($cleanPhone) {
                        $exists = User::where('phone', $cleanPhone)
                            ->where('id', '!=', $user->id)
                            ->exists();
                        if ($exists) {
                            $fail('No. WhatsApp ini sudah terdaftar di akun lain.');
                        }
                    }
                },
            ];
        }

        $request->validate($rules);

        // Jika belum login, buat user baru
        if (!Auth::check()) {
            // Auto-generate username dari name (slug + random 2 digit)
            $baseUsername = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $request->name));
            if (empty($baseUsername)) $baseUsername = 'user';
            $username = $baseUsername . rand(10, 99);
            while (User::where('username', $username)->exists()) {
                $username = $baseUsername . rand(10, 99);
            }

            $user = User::create([
                'name'     => $request->name,
                'username' => $username,
                'email'    => $request->email ?: null,
                'phone'    => $request->phone,
                'password' => Hash::make($request->password),
                'role'     => 'customer',
            ]);
            Auth::login($user);
            $request->session()->regenerate();
        } else {
            $user = Auth::user();
            // Simpan phone
            $phone = preg_replace('/[^0-9]/', '', $request->phone);
            $user->update(['phone' => $phone]);
        }

        // Cek jika sudah jadi dropshipper
        if ($user->dropshipper()->exists()) {
            return redirect()->route('dropship.dashboard')
                ->with('info', 'Anda sudah terdaftar sebagai Dropshipper.');
        }

        // Handle "lainnya" platform - require custom input if selected
        $platformOther = null;
        if (in_array(Dropshipper::PLATFORM_LAINNYA, $request->platforms)) {
            $request->validate([
                'platform_other' => 'required|string|max:100',
            ], [
                'platform_other.required' => 'Silakan isi nama platform kamu.',
            ]);
            $platformOther = $request->platform_other;
        }

        // Buat dropshipper profile
        $dropshipper = Dropshipper::create([
            'user_id' => $user->id,
            'dropshipper_code' => Dropshipper::generateCode(),
            'store_name' => $request->store_name,
            'platform' => $request->platforms[0] ?? null,
            'platforms' => $request->platforms,
            'platform_other' => $platformOther,
            'discount_percent' => config('dropship.discount_percent', 15),
            'status' => Dropshipper::STATUS_PENDING,
        ]);

        $user->active_mode = 'dropshipper';
        $user->save();

        // Redirect ke dropship dashboard (sama seperti affiliate redirect ke dashboard setelah daftar)
        return redirect()->route('dropship.dashboard')
            ->with('success', 'Pendaftaran Dropshipper berhasil! Tim FAFGEN akan mengaktifkan akun Anda dalam 1x24 jam.');
    }

    /**
     * Logout (pakai logout utama dari Auth)
     */
    public function logout()
    {
        Auth::logout();
        return redirect()->route('home');
    }

    /**
     * Show upgrade form (untuk user yang sudah login tapi belum dropshipper)
     */
    public function showUpgradeForm()
    {
        $user = Auth::user();

        // Jika sudah jadi dropshipper, redirect ke dashboard
        if ($user->dropshipper()->exists()) {
            return redirect()->route('dropship.dashboard')
                ->with('info', 'Anda sudah terdaftar sebagai Dropshipper.');
        }

        // Pass userData untuk pre-fill form
        $userData = [
            'name'  => $user->name,
            'email' => $user->email,
            'phone' => $user->phone ?? '',
        ];

        return view('dropship.auth.register-form', compact('userData'));
    }

    /**
     * Process upgrade to dropshipper (multiple platforms)
     */
    public function upgrade(Request $request)
    {
        $user = Auth::user();
        $validPlatforms = array_keys(Dropshipper::PLATFORM_LABELS);

        // Phone WAJIB untuk dropshipper (sama seperti affiliate)
        // Google user TIDAK punya phone dari Google — harus input manual
        $isGoogleUser = $user && $user->isGoogleOnly();

        $request->validate([
            'store_name' => 'required|string|max:255',
            'platforms' => 'required|array|min:1',
            'platforms.*' => 'required|string|in:' . implode(',', $validPlatforms),
            'phone' => [
                'required',
                'string',
                'max:20',
                function ($attribute, $value, $fail) use ($user) {
                    $cleanPhone = preg_replace('/[^0-9]/', '', $value);
                    if ($cleanPhone) {
                        $exists = \App\Models\User\User::where('phone', $cleanPhone)
                            ->where('id', '!=', $user->id)
                            ->exists();
                        if ($exists) {
                            $fail('No. WhatsApp ini sudah terdaftar di akun lain.');
                        }
                    }
                },
            ],
        ], [
            'store_name.required' => 'Nama toko wajib diisi.',
            'platforms.required' => 'Pilih minimal 1 platform.',
            'platforms.min' => 'Pilih minimal 1 platform.',
            'phone.required' => 'No. WhatsApp wajib diisi untuk jadi dropshipper.',
        ]);

        if ($user->dropshipper()->exists()) {
            return back()->with('error', 'Anda sudah terdaftar sebagai Dropshipper.');
        }

        // Normalize & save phone
        $phone = preg_replace('/[^0-9]/', '', $request->phone);
        $user->update(['phone' => $phone]);

        // Handle "lainnya" platform
        $platformOther = null;
        if (in_array(Dropshipper::PLATFORM_LAINNYA, $request->platforms)) {
            $request->validate([
                'platform_other' => 'required|string|max:100',
            ], [
                'platform_other.required' => 'Silakan isi nama platform lainnya.',
            ]);
            $platformOther = $request->platform_other;
        }

        // Buat dropshipper profile
        $dropshipper = Dropshipper::create([
            'user_id' => $user->id,
            'dropshipper_code' => Dropshipper::generateCode(),
            'store_name' => $request->store_name,
            'platform' => $request->platforms[0] ?? null,
            'platforms' => $request->platforms,
            'platform_other' => $platformOther,
            'discount_percent' => config('dropship.discount_percent', 15),
            'status' => Dropshipper::STATUS_PENDING,
        ]);

        $user->active_mode = 'dropshipper';
        $user->save();

        return redirect()->route('dropship.dashboard')
            ->with('success', 'Pendaftaran Dropshipper berhasil! Menunggu approval dari admin.');
    }
}
