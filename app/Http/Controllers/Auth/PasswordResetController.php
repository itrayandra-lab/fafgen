<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

/**
 * Lupa password lewat email. Tautan dikirim ke email akun (username, email, atau NIK boleh dipakai untuk mencari).
 * Karyawan (punya NIK) dikembalikan ke password bawaan = NIK dan diminta menggantinya sekali saat masuk berikutnya;
 * akun lain memilih password baru sendiri. Akun admin tidak bisa memakai jalur ini.
 */
class PasswordResetController extends Controller
{
    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    public function sendLink(Request $request)
    {
        $request->validate(['login' => 'required|string|max:255']);
        $login = trim($request->input('login'));

        $user = User::query()
            ->where(fn ($q) => $q->whereRaw('LOWER(email) = ?', [mb_strtolower($login)])
                ->orWhere('username', $login)
                ->orWhere('erp_employee_id', $login))
            ->whereNotNull('email')->where('email', '!=', '')
            ->whereNotIn('role', ['admin', 'super_admin'])
            ->first();

        if ($user) {
            try {
                Password::sendResetLink(['email' => $user->email]);
            } catch (\Throwable $e) {
                Log::error('Kirim email reset password gagal: ' . $e->getMessage(), ['user_id' => $user->id]);

                return back()->withErrors(['login' => 'Email belum bisa dikirim saat ini. Coba lagi nanti atau hubungi admin.'])->onlyInput('login');
            }
        }

        // Jawaban sama untuk akun yang ada maupun tidak, agar tidak bisa dipakai menebak akun
        return back()->with('success', 'Jika akun ditemukan dan punya email, tautan reset sudah dikirim ke email tersebut (berlaku 60 menit). Belum ada email masuk? Cek folder spam, atau hubungi admin.');
    }

    public function showReset(Request $request, string $token)
    {
        $user = $this->userForToken((string) $request->query('email'), $token);
        if (!$user) {
            return redirect()->route('password.request')->withErrors(['login' => 'Tautan reset tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.']);
        }

        return view('auth.reset-password', [
            'token'      => $token,
            'email'      => $user->email,
            'isEmployee' => $this->isEmployee($user),
            'nik'        => $user->erp_employee_id,
        ]);
    }

    public function reset(Request $request)
    {
        $request->validate(['token' => 'required|string', 'email' => 'required|email']);

        $user = $this->userForToken($request->input('email'), $request->input('token'));
        if (!$user) {
            return redirect()->route('password.request')->withErrors(['login' => 'Tautan reset tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.']);
        }

        $employee = $this->isEmployee($user);
        if (!$employee) {
            $request->validate(['new_password' => 'required|string|min:8|confirmed']);
        }

        // Password asli diset di callback (berbeda untuk karyawan); broker hanya butuh kuncinya ada
        $credentials = $request->only('email', 'token') + ['password' => $request->input('new_password', '')];

        $status = Password::reset($credentials, function (User $u) use ($request, $employee) {
            $u->forceFill([
                'password'             => Hash::make($employee ? $u->erp_employee_id : $request->input('new_password')),
                'password_is_set'      => true,
                'must_change_password' => $employee,
                'remember_token'       => Str::random(60), // sesi "ingat saya" yang lama tidak berlaku lagi
            ])->save();
        });

        if ($status !== Password::PASSWORD_RESET) {
            return redirect()->route('password.request')->withErrors(['login' => 'Tautan reset tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.']);
        }

        return redirect()->route('login')->with('success', $employee
            ? 'Password dikembalikan ke password bawaan (NIK Anda). Masuk dengan NIK sebagai username dan password, lalu ganti password Anda.'
            : 'Password berhasil diubah. Silakan masuk dengan password baru.');
    }

    private function userForToken(string $email, string $token): ?User
    {
        $broker = Password::broker();
        $user = $email !== '' ? $broker->getUser(['email' => $email]) : null;

        if (!$user || in_array($user->role, ['admin', 'super_admin'], true) || !$broker->tokenExists($user, $token)) {
            return null;
        }

        return $user;
    }

    private function isEmployee(User $user): bool
    {
        return !empty($user->erp_employee_id);
    }
}
