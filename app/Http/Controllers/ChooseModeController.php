<?php

namespace App\Http\Controllers;

use App\Services\ModeService;
use Illuminate\Http\Request;

class ChooseModeController extends Controller
{
    public function __construct(protected ModeService $modeService)
    {
    }

    /**
     * Halaman pilih mode untuk pengguna dengan 2 profil atau lebih.
     */
    public function index()
    {
        $user = auth()->user();
        $profiles = [];

        // Distributor punya mode sendiri dan menggantikan mode affiliate
        if ($this->modeService->userHasDistributorAccess($user)) {
            $profiles['distributor'] = [
                'label' => 'Distributor',
                'icon' => '👑',
                'color' => '#f43f5e',
                'bg' => '#fff1f2',
                'desc' => __('messages.mode_distributor_desc'),
                'badge' => 'Distributor',
            ];
        } elseif ($user->isAffiliate()) {
            $profiles['affiliate'] = [
                'label' => 'Affiliate',
                'icon' => '💰',
                'color' => '#10b981',
                'bg' => '#ecfdf5',
                'desc' => __('messages.mode_affiliate_desc'),
                'badge' => 'Affiliate',
            ];
        }

        if ($user->isDropshipper()) {
            $profiles['dropshipper'] = [
                'label' => 'Dropshipper',
                'icon' => '📦',
                'color' => '#3b82f6',
                'bg' => '#eff6ff',
                'desc' => __('messages.mode_dropshipper_desc'),
                'badge' => $user->dropshipper->discount_percent . '% Diskon',
            ];
        }

        if ($user->isActiveEmployee()) {
            $rate = $user->employeeProfile?->employee_rate ?? 60;
            $profiles['employee'] = [
                'label' => __('messages.admin_employees') ?? 'Karyawan',
                'icon' => '💼',
                'color' => '#8b5cf6',
                'bg' => '#f5f3ff',
                'desc' => __('messages.mode_employee_desc'),
                'badge' => (100 - $rate) . '% Diskon',
            ];
        }

        if (empty($profiles)) {
            return redirect()->route('shop.index');
        }

        return view('choose-mode', compact('profiles'));
    }

    /**
     * Simpan mode pilihan lalu arahkan ke tujuannya.
     */
    public function select(Request $request)
    {
        $request->validate([
            'mode' => 'required|in:affiliate,distributor,dropshipper,employee',
        ]);

        $user = auth()->user();
        $mode = $request->mode;

        // Pastikan pengguna memang punya profil itu
        if ($mode === 'distributor' && !$this->modeService->userHasDistributorAccess($user)) {
            return back()->with('error', __('messages.mode_no_distributor_profile'));
        }
        if ($mode === 'affiliate' && !$this->modeService->canAccessMode($user, 'affiliate')) {
            return back()->with('error', __('messages.mode_no_affiliate_profile'));
        }
        if ($mode === 'dropshipper' && !$user->isDropshipper()) {
            return back()->with('error', __('messages.mode_no_dropshipper_profile'));
        }
        if ($mode === 'employee' && !$user->isActiveEmployee()) {
            return back()->with('error', __('messages.mode_no_employee_profile'));
        }

        $user->update(['active_mode' => $mode]);
        session(['active_mode' => $mode]);

        return match ($mode) {
            'distributor' => redirect()->route('distributor.dashboard')
                ->with('success', __('messages.mode_distributor_active')),
            'affiliate' => redirect()->route('affiliate.dashboard')
                ->with('success', __('messages.mode_affiliate_active')),
            'dropshipper' => redirect()->route('shop.index')
                ->with('success', __('messages.mode_dropshipper_active')),
            'employee' => redirect()->route('shop.index')
                ->with('success', __('messages.mode_employee_active')),
        };
    }
}
