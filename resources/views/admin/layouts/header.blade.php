<div class="shadow-sm">
    <div class="relative bg-white flex w-full items-center px-5 py-2.5 dark:bg-[#0e1726]">
        <div class="horizontal-logo flex lg:hidden justify-between items-center ltr:mr-2 rtl:ml-2">
            <a href="{{ route('admin.dashboard') }}" class="main-logo flex items-center shrink-0">
                @include('fafra.logo', ['size' => 17, 'dark' => false])
            </a>
            <a href="javascript:;" class="collapse-icon flex-none dark:text-[#d0d2d6] hover:text-primary dark:hover:text-primary flex lg:hidden ltr:ml-2 rtl:mr-2 p-2 rounded-full bg-white-light/40 dark:bg-dark/40 hover:bg-white-light/90 dark:hover:bg-dark/60" @click="$store.app.toggleSidebar()">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M20 7L4 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path opacity="0.5" d="M20 12L4 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M20 17L4 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            </a>
        </div>

        <div class="ltr:mr-2 rtl:ml-2 hidden sm:block">
            <ul class="flex items-center space-x-2 rtl:space-x-reverse dark:text-[#d0d2d6]">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="block p-2 rounded-full bg-white-light/40 dark:bg-dark/40 hover:text-primary hover:bg-white-light/90 dark:hover:bg-dark/60">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M2 12.2039C2 9.91549 2 8.77128 2.5192 7.82274C3.0384 6.87421 3.98695 6.28551 5.88403 5.10813L7.88403 3.86687C9.88939 2.62229 10.8921 2 12 2C13.1079 2 14.1106 2.62229 16.116 3.86687L18.116 5.10812C20.0131 6.28551 20.9616 6.87421 21.4808 7.82274C22 8.77128 22 9.91549 22 12.2039V13.725C22 17.6258 22 19.5763 20.8284 20.7881C19.6569 22 17.7712 22 14 22H10C6.22876 22 4.34315 22 3.17157 20.7881C2 19.5763 2 17.6258 2 13.725V12.2039Z" fill="currentColor"/><path d="M9 17.25C8.58579 17.25 8.25 17.5858 8.25 18C8.25 18.4142 8.58579 18.75 9 18.75H15C15.4142 18.75 15.75 18.4142 15.75 18C15.75 17.5858 15.4142 17.25 15 17.25H9Z" fill="currentColor"/></svg>
                    </a>
                </li>
            </ul>
        </div>

        <div class="flex items-center space-x-1.5 lg:space-x-2 rtl:space-x-reverse ltr:ml-auto rtl:mr-auto dark:text-[#d0d2d6]">

            <!-- Dark mode toggle -->
            <a href="javascript:;" class="flex-none block p-2 rounded-full bg-white-light/40 dark:bg-dark/40 hover:text-primary hover:bg-white-light/90 dark:hover:bg-dark/60" @click="$store.app.toggleDarkMode()">
                <template x-if="$store.app.theme === 'light'">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M21.0672 11.8568L20.4253 11.469L21.0672 11.8568ZM12.1432 2.93276L11.7553 2.29085V2.29085L12.1432 2.93276ZM21.9998 13.5C21.9998 18.7467 17.7466 23 12.4999 23V25C18.8511 25 23.9998 19.8513 23.9998 13.5H21.9998ZM12.4999 23C7.25329 23 2.99985 18.7467 2.99985 13.5H0.999847C0.999847 19.8513 6.14864 25 12.4999 25V23ZM2.99985 13.5C2.99985 8.25336 7.25329 4.00001 12.4999 4.00001V2.00001C6.14864 2.00001 0.999847 7.14881 0.999847 13.5H2.99985ZM15.5 4.00001C15.5 4.00001 15.5 4.00001 15.5 4.00001V2.00001C15.5 2.00001 15.5 2.00001 15.5 2.00001V4.00001ZM21.7091 12.2447C21.8976 11.9286 22.0001 11.5 22.0001 11.5H20.0001C20.0001 11.5 20.0001 11.5 20.0001 11.5L21.7091 12.2447Z" fill="currentColor"/></svg>
                </template>
                <template x-if="$store.app.theme === 'dark'">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="5" stroke="currentColor" stroke-width="1.5"/><path d="M12 2V4M12 20V22M4 12H2M22 12H20M19.7782 4.2218L18.364 5.63604M5.63604 18.364L4.22183 19.7782M19.7782 19.7782L18.364 18.364M5.63604 5.63604L4.22183 4.2218" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                </template>
            </a>

            @php use Illuminate\Support\Str; @endphp
<!-- Notification Bell -->
            @php
                $adminUser = auth()->user();
                $unreadCount = $adminUser ? $adminUser->unreadNotifications()->count() : 0;
            @endphp
            <div class="relative shrink-0" x-data="{ notifOpen: false }">
                <button type="button" class="relative flex-none block p-2 rounded-full bg-white-light/40 dark:bg-dark/40 hover:text-primary hover:bg-white-light/90 dark:hover:bg-dark/60 transition" @click="notifOpen = !notifOpen; $nextTick(() => document.getElementById('notifDropdown').classList.toggle('hidden'))">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18 8A6 6 0 106 8c0 7-3 9-3 9h18s-3-2-3-9zM13.73 21a2 2 0 01-3.46 0" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    @if($unreadCount > 0)
                    <span class="absolute -top-0.5 -right-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-danger text-[9px] font-bold text-white">
                        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                    </span>
                    @endif
                </button>
                {{-- Notification Dropdown --}}
                <div id="notifDropdown" class="hidden absolute ltr:right-0 rtl:left-0 top-full mt-2 w-80 bg-white dark:bg-[#1b2e4b] rounded-[10px] shadow-[0_20px_30px_rgba(89,102,122,0.15)] dark:shadow-[0_20px_30px_rgba(0,0,0,0.4)] z-[60] overflow-hidden" x-show="notifOpen" x-cloak>
                    <div style="padding:14px 16px;border-bottom:1px solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;">
                        <span style="font-weight:700;font-size:13px;">Notifikasi</span>
                        @if($unreadCount > 0)
                        <a href="{{ route('admin.notifications.index') }}" style="font-size:11px;color:#a57c36;font-weight:600;">Lihat Semua →</a>
                        @endif
                    </div>
                    <div style="max-height:360px;overflow-y:auto;">
                        @forelse($adminUser->unreadNotifications()->take(5)->get() as $notif)
                        <div style="padding:12px 16px;border-bottom:1px solid #f1f5f9;display:flex;gap:12px;align-items:flex-start;background:@if(is_null($notif->read_at)) #f8f1de; @endif">
                            <div style="flex:none;width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:16px;background:@if(($notif->data['type'] ?? '') === 'success') #f8f1de; @elseif(($notif->data['type'] ?? '') === 'error') #fff1f2; @else #f8f1de; @endif">
                                @if(($notif->data['type'] ?? '') === 'success') ✅
                                @elseif(($notif->data['type'] ?? '') === 'error') ❌
                                @else 📋 @endif
                            </div>
                            <div style="flex:1;min-width:0;">
                                <div style="font-size:12px;font-weight:600;margin-bottom:2px;">{{ $notif->data['title'] ?? 'Notifikasi' }}</div>
                                <div style="font-size:11px;color:#64748b;line-height:1.4;margin-bottom:4px;">{{ Str::limit($notif->data['message'] ?? $notif->data['body'] ?? '', 80) }}</div>
                                <div style="font-size:10px;color:#94a3b8;">{{ $notif->created_at->diffForHumans() }}</div>
                                @if(!empty($notif->data['url']))<a href="{{ $notif->data['url'] }}" style="display:inline-block;margin-top:4px;font-size:11px;color:#a57c36;font-weight:700;">Buka →</a>@endif
                            </div>
                            @if(is_null($notif->read_at))
                            <form method="POST" action="{{ route('admin.notifications.mark-read', $notif->id) }}" style="flex:none;margin:0;">@csrf<button type="submit" style="flex:none;width:24px;height:24px;border-radius:50%;background:#a57c36;color:#fff;font-size:11px;display:flex;align-items:center;justify-content:center;opacity:0.7;" title="Tandai sudah dibaca">✓</button></form>
                            @endif
                        </div>
                        @empty
                        <div style="padding:32px 16px;text-align:center;color:#94a3b8;font-size:13px;">
                            <div style="font-size:28px;margin-bottom:8px;">🔔</div>
                            Tidak ada notifikasi baru
                        </div>
                        @endforelse
                    </div>
                    @if($unreadCount > 0)
                    <div style="padding:10px 16px;text-align:center;border-top:1px solid #f1f5f9;">
                        <form method="POST" action="{{ route('admin.notifications.mark-all-read') }}" style="margin:0;">@csrf<button type="submit" style="font-size:12px;color:#a57c36;font-weight:600;">✓ Tandai semua sudah dibaca</button></form>
                    </div>
                    @endif
                </div>
                {{-- Close on outside click --}}
                <div x-show="notifOpen" @click="notifOpen = false" x-cloak style="position:fixed;inset:0;z-[55]"></div>
            </div>

            <!-- User dropdown -->
            <div class="dropdown shrink-0 flex" x-data="dropdown">
                <button type="button" class="relative group block" @click="toggle">
                    <div class="w-9 h-9 rounded-full bg-[#a57c36] flex items-center justify-center text-white font-bold text-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </button>
                <ul x-cloak x-show="open" @click.outside="open = false" x-transition class="!absolute ltr:right-0 rtl:left-0 top-full mt-2 w-[230px] bg-white dark:bg-[#1b2e4b] rounded-[10px] shadow-[0_20px_30px_rgba(89,102,122,0.1)] dark:shadow-[0_20px_30px_rgba(0,0,0,0.4)] z-50 p-2">
                    <li class="px-4 py-3 border-b border-white-light dark:border-white-light/10">
                        <div class="font-semibold text-sm">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-gray-400">{{ auth()->user()->email }}</div>
                        @php
                            $roleLabels = [
                                'super_admin' => __('messages.admin_super_admin') ?? 'Super Admin',
                                'admin' => __('messages.admin_administrator') ?? 'Administrator',
                                'content_manager' => __('messages.admin_content_manager') ?? 'Content Manager',
                                'employee' => __('messages.admin_employees'),
                                'distributor' => __('messages.admin_distributors'),
                                'customer' => __('messages.admin_customer') ?? 'Customer',
                            ];
                            $role = auth()->user()->role;
                            $roleLabel = $roleLabels[$role] ?? (str_contains($role, 'affiliate') ? 'Affiliate' : 'User');
                            $isAdminUser = in_array($role, ['admin', 'super_admin', 'content_manager']);
                        @endphp
                        <div class="text-xs text-primary mt-1">{{ $roleLabel }}</div>
                    </li>

                    {{-- Menu khusus ADMIN: Manajemen User, Pengaturan, Karyawan --}}
                    @if($isAdminUser)
                    <li>
                        <a href="{{ route('admin.users.index') }}" class="w-full text-left px-4 py-2 text-sm hover:text-primary flex items-center gap-2">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M17 21v-2a4 4 0 00-8 0v-2h8m-16 12v2a4 4 0 008v-2m8 8v2a4 4 0 01-8 0m16-6V5a2 2 0 00-2-2h-4a2 2 0 00-2-2v6a2 2 0 002v4h4a2 2 0 002-2zm0-16H7a2 2 0 00-2-2V3a2 2 0 00-2-2h4a2 2 0 00-2-2v14a2 2 0 002 2h10a2 2 0 002 2v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Manajemen User
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.employees.index') }}" class="w-full text-left px-4 py-2 text-sm hover:text-primary flex items-center gap-2">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" fill="currentColor"/><path d="M15 10C15 11.6569 13.6569 13 12 13C10.3431 13 9 11.6569 9 10C9 8.34315 10.3431 7 12 7C13.6569 7 15 8.34315 15 10Z" fill="currentColor"/><path d="M6 18C6 15.7909 8.68629 14 12 14C15.3137 14 18 15.7909 18 18" stroke="white" stroke-width="1.5" stroke-linecap="round"/></svg>
                            Manajemen Karyawan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.settings.index') }}" class="w-full text-left px-4 py-2 text-sm hover:text-primary flex items-center gap-2">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 15C13.6569 15 15 13.6569 15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15Z" fill="currentColor"/><path opacity="0.5" d="M2 12.88V11.12C2 10.08 2.85 9.22 3.9 9.22C5.71 9.22 6.45 7.94 5.54 6.37C5.02 5.47 5.33 4.3 6.24 3.78L7.97 2.79C8.76 2.32 9.78 2.6 10.25 3.39L10.36 3.58C11.26 5.15 12.74 5.15 13.65 3.58L13.76 3.39C14.23 2.6 15.25 2.32 16.04 2.79L17.77 3.78C18.68 4.3 18.99 5.47 18.47 6.37C17.56 7.94 18.3 9.22 20.11 9.22C21.15 9.22 22.01 10.07 22.01 11.12V12.88C22.01 13.92 21.16 14.78 20.11 14.78C18.3 14.78 17.56 16.06 18.47 17.63C18.99 18.54 18.68 19.7 17.77 20.22L16.04 21.21C15.25 21.68 14.23 21.4 13.76 20.61L13.65 20.42C12.75 18.85 11.27 18.85 10.36 20.42L10.25 20.61C9.78 21.4 8.76 21.68 7.97 21.21L6.24 20.22C5.33 19.7 5.02 18.53 5.54 17.63C6.45 16.06 5.71 14.78 3.9 14.78C2.85 14.78 2 13.92 2 12.88z" fill="currentColor"/></svg>
                            Pengaturan Sistem
                        </a>
                    </li>
                    @endif

                    {{-- Lihat Toko — untuk SEMUA user --}}
                    <li>
                        <a href="{{ url('/store') }}" target="_blank" class="w-full text-left px-4 py-2 text-sm hover:text-primary flex items-center gap-2">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" fill="currentColor"/><path d="M15 12H9M15 12L13 10M15 12L13 14" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            {{ __('messages.admin_view_store') }}
                        </a>
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-danger hover:bg-danger/10 rounded flex items-center gap-2">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M9 2H7C4.23858 2 2 4.23858 2 7V17C2 19.7614 4.23858 22 7 22H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M15 16L19 12M19 12L15 8M19 12H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                {{ __('messages.admin_logout') }}
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
