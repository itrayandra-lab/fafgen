<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Models\User\EmployeeProfile;
use App\Services\EmployeeQuota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    /**
     * Daftar karyawan. Akun dibuat otomatis saat karyawan pertama kali masuk lewat ERP.
     * Karyawan yang dinonaktifkan tetap tampil di sini supaya bisa diaktifkan kembali.
     */
    public function index()
    {
        $employees = EmployeeProfile::with('user')
            ->whereHas('user')
            ->orderByDesc('updated_at')
            ->get()
            ->each(function (EmployeeProfile $e) {
                $e->used_this_month = $e->user ? EmployeeQuota::used($e->user) : 0;
            });

        return view('admin.employees.index', [
            'employees' => $employees,
            'limit'     => EmployeeQuota::limit(),
        ]);
    }

    /** Batas jumlah transaksi berdiskon karyawan per bulan (aturan dari bagian produksi). */
    public function updateLimit(Request $request)
    {
        $data = $request->validate(['limit' => 'required|integer|min:1|max:50']);

        SiteSetting::updateOrCreate(
            ['key' => EmployeeQuota::KEY],
            ['value' => (string) $data['limit'], 'group' => 'employee', 'description' => 'Batas transaksi berdiskon karyawan per bulan', 'is_active' => true]
        );

        return back()->with('success', "Batas belanja diskon karyawan sekarang {$data['limit']} transaksi per bulan. Berlaku langsung.");
    }

    /**
     * Aktifkan atau nonaktifkan karyawan.
     * Nonaktif = role jadi 'user' (harga karyawan hilang); aktif = role kembali 'employee'.
     */
    public function toggle(EmployeeProfile $employeeProfile)
    {
        $newStatus = $employeeProfile->employee_status === 'active' ? 'inactive' : 'active';
        $employeeProfile->update(['employee_status' => $newStatus]);

        $employeeProfile->user->update(['role' => $newStatus === 'inactive' ? 'user' : 'employee']);

        return back()->with('success', $newStatus === 'inactive'
            ? "{$employeeProfile->user->name} dinonaktifkan. Harga karyawan dan dashboard karyawannya tidak bisa dipakai."
            : "{$employeeProfile->user->name} diaktifkan kembali.");
    }

    /**
     * Reset password ke NIK, hanya atas permintaan. Karyawan diminta mengganti password SEKALI saat masuk berikutnya
     * (bukan tiap kali masuk).
     */
    public function resetPassword(EmployeeProfile $employeeProfile)
    {
        $user = $employeeProfile->user;
        $nik = $user?->erp_employee_id;

        if (!$user || !$nik) {
            return back()->with('error', 'Karyawan ini belum punya NIK, jadi password tidak bisa direset ke NIK.');
        }

        $user->forceFill([
            'password'             => Hash::make($nik),
            'password_is_set'      => true,
            'must_change_password' => true,
            'remember_token'       => Str::random(60),   // sesi "ingat saya" yang lama tidak berlaku lagi
        ])->save();

        return back()->with('success', "Password {$user->name} direset ke NIK ({$nik}). Dia akan diminta menggantinya sekali saat masuk berikutnya.");
    }

    /**
     * Sync karyawan dari ERP lewat endpoint massal. Akun individual dibuat otomatis saat login pertama.
     */
    public function syncFromErp()
    {
        $erpService = app(\App\Services\ErpService::class);

        if (!$erpService->isEnabled() || empty(config('erp.api_key'))) {
            return back()->with('error', 'ERP bulk sync belum aktif atau ERP_API_KEY belum diset di .env.');
        }

        $result = $erpService->syncEmployees();

        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        return back()->with('success', "Sync selesai! {$result['synced']} karyawan disinkronkan."
            . ($result['errors'] > 0 ? " {$result['errors']} gagal." : ''));
    }
}
