@extends('admin.layouts.app')
@section('title', 'Pengguna')

@section('content')
<div>
    <ul class="flex space-x-2 rtl:space-x-reverse mb-6">
        <li><a href="{{ route('admin.dashboard') }}" class="text-primary hover:underline">Dashboard</a></li>
        <li class="before:content-['/'] ltr:before:mr-2"><span>Pengguna</span></li>
    </ul>

    <div class="panel">
        <div class="flex items-center justify-between mb-5 flex-wrap gap-3">
            <h5 class="font-semibold text-lg dark:text-white-light">Semua Pengguna</h5>
            <div class="flex gap-2 flex-wrap">
                @if(auth()->user()->isSuperAdmin())
                <button type="button" class="btn btn-primary" onclick="document.getElementById('createUserModal').style.display='flex'">
                    + Buat Pengguna
                </button>
                @endif
                <form method="GET" class="flex gap-2">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama/email..." class="form-input w-auto">
                    <button type="submit" class="btn btn-outline-primary">Cari</button>
                </form>
            </div>
        </div>

        {{-- Filter Pills --}}
        <div class="flex flex-wrap gap-2 mb-5">
            <a href="{{ route('admin.users.index') }}"
               class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all {{ !request('affiliate_status') ? 'text-white' : 'text-gray-600 hover:text-gray-800 dark:text-gray-400' }}"
               style="{{ !request('affiliate_status') ? 'background:linear-gradient(135deg,#a57c36,#6b8cff);' : 'background:#f3f4f6;' }}">
                📊 Semua ({{ $stats['total'] }})
            </a>
            <a href="{{ route('admin.users.index', ['affiliate_status' => 'regular']) }}"
               class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all {{ request('affiliate_status') === 'regular' ? 'text-white' : 'text-gray-600 hover:text-gray-800 dark:text-gray-400' }}"
               style="{{ request('affiliate_status') === 'regular' ? 'background:linear-gradient(135deg,#6b7280,#9ca3af);' : 'background:#f3f4f6;' }}">
                👤 User Biasa ({{ $stats['regular'] }})
            </a>
            <a href="{{ route('admin.users.index', ['affiliate_status' => 'affiliate']) }}"
               class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all {{ request('affiliate_status') === 'affiliate' ? 'text-white' : 'text-gray-600 hover:text-gray-800 dark:text-gray-400' }}"
               style="{{ request('affiliate_status') === 'affiliate' ? 'background:linear-gradient(135deg,#a57c36,#d9b56b);' : 'background:#f3f4f6;' }}">
                🔗 Affiliate ({{ $stats['affiliate'] }})
            </a>
            <a href="{{ route('admin.users.index', ['affiliate_status' => 'distributor']) }}"
               class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all {{ request('affiliate_status') === 'distributor' ? 'text-white' : 'text-gray-600 hover:text-gray-800 dark:text-gray-400' }}"
               style="{{ request('affiliate_status') === 'distributor' ? 'background:linear-gradient(135deg,#a57c36,#a78bfa);' : 'background:#f3f4f6;' }}">
                🏆 Distributor ({{ $stats['distributor'] }})
            </a>
            <a href="{{ route('admin.users.index', ['affiliate_status' => 'admin']) }}"
               class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all {{ request('affiliate_status') === 'admin' ? 'text-white' : 'text-gray-600 hover:text-gray-800 dark:text-gray-400' }}"
               style="{{ request('affiliate_status') === 'admin' ? 'background:linear-gradient(135deg,#f59e0b,#fbbf24);' : 'background:#f3f4f6;' }}">
                🛡️ Admin ({{ $stats['admin'] }})
            </a>
        </div>

        <div class="table-responsive">
            <table class="table-hover">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Pesanan</th>
                        <th>Bergabung</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-[#a57c36] flex items-center justify-center text-white font-bold text-sm shrink-0">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <span class="font-semibold">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="text-sm text-gray-400">{{ $user->email }}</td>
                        <td>
                            <div class="flex flex-col gap-1.5">
                                <span class="badge {{ $user->role === 'admin' || $user->role === 'super_admin' ? 'badge-outline-primary' : 'badge-outline-secondary' }}">
                                    {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                </span>
                                @if($user->affiliate)
                                    @if($user->affiliate->tier === 'distributor')
                                        <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold" style="background:linear-gradient(135deg,#a57c36,#a78bfa);color:#fff;box-shadow:0 2px 8px rgba(139,92,246,0.25);">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                                            <span>🏆 Distributor (20%)</span>
                                        </div>
                                    @else
                                        @php
                                            $tierColors = [
                                                'basic' => 'background:linear-gradient(135deg,#a57c36,#60a5fa);box-shadow:0 2px 8px rgba(165,124,54,0.25);',
                                                'growth' => 'background:linear-gradient(135deg,#a57c36,#d9b56b);box-shadow:0 2px 8px rgba(165,124,54,0.25);',
                                                'champion' => 'background:linear-gradient(135deg,#f59e0b,#fbbf24);box-shadow:0 2px 8px rgba(245,158,11,0.25);',
                                            ];
                                        @endphp
                                        <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold" style="{{ $tierColors[$user->affiliate->agent_tier ?? 'basic'] }}color:#fff;">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                            <span>{{ ucfirst($user->affiliate->agent_tier ?? 'basic') }} Affiliate</span>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </td>
                        <td>{{ $user->orders_count }}</td>
                        <td class="text-sm text-gray-400">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-info">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-gray-400 py-8">{{ __('messages.no_users') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $users->links('vendor.pagination.tailwind') }}</div>
    </div>
</div>

{{-- Create User Modal (Super Admin only) --}}
@if(auth()->user()->isSuperAdmin())
<div id="createUserModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:999;align-items:center;justify-content:center;">
  <div class="panel" style="width:100%;max-width:450px;margin:20px;">
    <div class="flex items-center justify-between mb-5">
      <h5 class="font-semibold text-lg">Buat Pengguna Baru</h5>
      <button onclick="document.getElementById('createUserModal').style.display='none'" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
    </div>
    <form action="{{ route('admin.users.create-admin') }}" method="POST">
      @csrf
      <div class="space-y-4">
        <div>
          <label class="block text-sm font-medium mb-1">Nama <span class="text-danger">*</span></label>
          <input type="text" name="name" class="form-input" placeholder="Nama pengguna" required>
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Email <span class="text-danger">*</span></label>
          <input type="email" name="email" class="form-input" placeholder="email@example.com" required>
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Role <span class="text-danger">*</span></label>
          <select name="role" class="form-select" required>
            <option value="">Pilih Role</option>
            <option value="user">User</option>
            <option value="admin">Admin</option>
            <option value="finance">Finance</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Password <span class="text-danger">*</span></label>
          <input type="text" name="password" class="form-input" value="{{ \Illuminate\Support\Str::random(8) }}" required>
          <p class="text-xs text-gray-400 mt-1">Catat password ini untuk diberikan ke pengguna</p>
        </div>
      </div>
      <div class="flex justify-end gap-3 mt-6">
        <button type="button" onclick="document.getElementById('createUserModal').style.display='none'" class="btn btn-outline-danger">{{ __('messages.cancel') }}</button>
        <button type="submit" class="btn btn-primary">Buat Pengguna</button>
      </div>
    </form>
  </div>
</div>
@endif
@endsection
