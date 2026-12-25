<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends \App\Http\Controllers\Controller
{
    public function index(Request $request)
    {
        $query = User::with('affiliate')->withCount('orders')->latest();

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->q}%")
                  ->orWhere('email', 'like', "%{$request->q}%");
            });
        }
        
        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        
        // Filter by affiliate status
        if ($request->filled('affiliate_status')) {
            switch ($request->affiliate_status) {
                case 'regular':
                    // User biasa (tidak ada affiliate)
                    $query->whereDoesntHave('affiliate')->where('role', 'user');
                    break;
                case 'affiliate':
                    // User yang sudah jadi affiliate (tier = affiliate)
                    $query->whereHas('affiliate', function($q) {
                        $q->where('tier', 'affiliate');
                    });
                    break;
                case 'distributor':
                    // User yang sudah jadi distributor (tier = distributor)
                    $query->whereHas('affiliate', function($q) {
                        $q->where('tier', 'distributor');
                    });
                    break;
                case 'admin':
                    // Admin & Super Admin
                    $query->whereIn('role', ['admin', 'super_admin']);
                    break;
            }
        }

        $users = $query->paginate(15)->withQueryString();
        
        // Stats for filter pills
        $stats = [
            'total' => User::count(),
            'regular' => User::whereDoesntHave('affiliate')->where('role', 'user')->count(),
            'affiliate' => User::whereHas('affiliate', function($q) {
                $q->where('tier', 'affiliate');
            })->count(),
            'distributor' => User::whereHas('affiliate', function($q) {
                $q->where('tier', 'distributor');
            })->count(),
            'admin' => User::whereIn('role', ['admin', 'super_admin'])->count(),
        ];
        
        return view('admin.users.index', compact('users', 'stats'));
    }

    public function show(User $user)
    {
        $user->load('orders');
        return view('admin.users.show', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:user,admin,super_admin',
        ]);

        // Only super_admin can assign admin/super_admin roles
        if (in_array($request->role, ['admin', 'super_admin']) && !auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang bisa mengubah role ke Admin.');
        }

        // Admin biasa tidak boleh mengubah (mis. menurunkan) akun admin/super_admin
        if (in_array($user->role, ['admin', 'super_admin'], true) && !auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'Hanya Super Admin yang bisa mengubah role akun Admin.');
        }

        $user->update(['role' => $request->role]);
        return back()->with('success', 'Role pengguna berhasil diperbarui.');
    }

    /**
     * Create a new user (Super Admin only)
     */
    public function createAdmin(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin yang bisa membuat pengguna baru.');
        }

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:user,admin,finance',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'username' => Str::slug($request->name) . rand(10, 99),
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return back()->with('success', "Pengguna '{$request->name}' berhasil dibuat dengan role " . ucfirst($request->role) . ".");
    }
}
