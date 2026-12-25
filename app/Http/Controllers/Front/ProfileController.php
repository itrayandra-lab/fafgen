<?php

namespace App\Http\Controllers\Front;

use App\Models\User\User;
use App\Models\User\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends \App\Http\Controllers\Controller
{
    public function index()
    {
        $user = auth()->user();
        return view('profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ];

        if ($request->filled('password')) {
            $rules['password'] = ['required', 'confirmed', Password::min(8)];
            $rules['current_password'] = 'required';
        }

        $request->validate($rules);

        if ($request->filled('current_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => __('messages.profile_password_not_match')]);
            }
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', __('messages.profile_updated'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'nullable',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        // Refresh user dari DB agar data terbaru
        $user = User::find($user->id);

        // Skip current password verification untuk:
        // 1. Google user (password = placeholder)
        // 2. ERP user (must_change_password = true) — mereka login via NIK, tidak punya password lama
        //    Mereka tidak punya "current password" untuk diverifikasi
        $isGoogleUser = $user->isGoogleOnly(); // belum pernah membuat password sendiri: tidak ada password lama
        $isErpUserNeedingPasswordChange = $user->erp_employee_id && $user->must_change_password;

        if (!$isGoogleUser && !$isErpUserNeedingPasswordChange) {
            if (!$request->filled('current_password')) {
                return back()->with('error', __('messages.profile_current_password_required'));
            }
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->with('error', __('messages.profile_password_not_match'));
            }
        }

        $user->password = Hash::make($request->new_password);
        $user->password_is_set = true; // sekarang bisa masuk dengan email + password juga
        // Clear must_change_password flag setelah user mengganti password
        $user->must_change_password = false;
        $user->save();

        // Setelah ganti password: satu profil langsung ke modenya; 2+ profil memilih mode dulu,
        // supaya diskon karyawan tidak ikut terbawa ke peran lain.
        return app(\App\Services\ModeService::class)
            ->redirectAfterLogin($user, 'Password berhasil diubah! Selamat berbelanja 💚');
    }

    public function addresses()
    {
        $addresses = auth()->user()->addresses()->orderBy('is_default', 'desc')->get();
        $max = \App\Models\User\UserAddress::MAX_PER_USER;
        return view('profile.addresses', compact('addresses', 'max'));
    }

    public function storeAddress(Request $request)
    {
        $request->validate([
            'label' => 'required|string|max:100',
            'recipient_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'street' => 'required|string|min:5|max:500',
            'address' => 'nullable|string|max:255',
            'province_name' => 'required|string|max:255',
            'city_name' => 'required|string|max:255',
            'district' => 'nullable|string|max:255',
            'village' => 'nullable|string|max:255',
            'postal_code' => 'required|string|max:10',
        ]);

        $user = auth()->user();

        if ($user->addresses()->count() >= \App\Models\User\UserAddress::MAX_PER_USER) {
            return back()->withInput()->with('error', 'Alamat tersimpan sudah ' . \App\Models\User\UserAddress::MAX_PER_USER . ' (batas maksimal). Ubah atau hapus salah satu dulu untuk menambah alamat baru.');
        }

        // Alamat pertama otomatis jadi alamat utama
        $makeDefault = $request->boolean('is_default') || !$user->addresses()->exists();
        if ($makeDefault) {
            $user->addresses()->update(['is_default' => false]);
        }

        $user->addresses()->create([
            'label' => $request->label,
            'recipient_name' => $request->recipient_name,
            'phone' => $request->phone,
            'street' => $request->street,
            'address' => $request->address,
            'province_name' => $request->province_name, // from hidden input
            'city_name' => $request->city_name, // from hidden input
            'district' => $request->district_name, // from hidden input
            'village' => $request->village_name, // from hidden input
            'postal_code' => $request->postal_code,
            'notes' => $request->notes,
            'is_default' => $makeDefault,
        ]);

        return back()->with('success', __('messages.profile_address_added'));
    }

    public function updateAddress(Request $request, int $id)
    {
        $address = UserAddress::where('user_id', auth()->id())->findOrFail($id);

        $request->validate([
            'label' => 'required|string|max:100',
            'recipient_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'street' => 'required|string|min:5|max:500',
            'address' => 'nullable|string|max:255',
            'province_name' => 'required|string|max:255',
            'city_name' => 'required|string|max:255',
            'district' => 'nullable|string|max:255',
            'village' => 'nullable|string|max:255',
            'postal_code' => 'required|string|max:10',
        ]);

        if ($request->boolean('is_default')) {
            auth()->user()->addresses()->where('id', '!=', $id)->update(['is_default' => false]);
        }

        $address->update([
            'label' => $request->label,
            'recipient_name' => $request->recipient_name,
            'phone' => $request->phone,
            'street' => $request->street,
            'address' => $request->address,
            'province_name' => $request->province_name, // from hidden input
            'city_name' => $request->city_name, // from hidden input
            'district' => $request->district_name, // from hidden input
            'village' => $request->village_name, // from hidden input
            'postal_code' => $request->postal_code,
            'notes' => $request->notes,
            'is_default' => $request->boolean('is_default'),
        ]);

        return back()->with('success', __('messages.profile_address_updated'));
    }

    public function setDefaultAddress(int $id)
    {
        $user = auth()->user();

        $address = $user->addresses()->findOrFail($id);   // cek dulu: id salah tidak boleh menghapus alamat utama
        $user->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return back()->with('success', __('messages.profile_default_address_changed'));
    }

    public function deleteAddress(int $id)
    {
        $address = UserAddress::where('user_id', auth()->id())
            ->findOrFail($id);

        $wasDefault = $address->is_default;
        $address->delete();

        // Alamat utama dihapus: alamat terbaru yang tersisa menjadi alamat utama
        if ($wasDefault) {
            $next = UserAddress::where('user_id', auth()->id())->latest('id')->first();
            $next?->update(['is_default' => true]);
        }

        return back()->with('success', __('messages.profile_address_deleted'));
    }
}
