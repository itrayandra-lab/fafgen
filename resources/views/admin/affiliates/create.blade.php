@extends('admin.layouts.app')
@section('title', 'Tambah Affiliate')
@section('content')
@php
    $preset = request('preset');
    $presetTier = match($preset) {
        'affiliate' => 'affiliate',
        'distributor', 'distributor-internal', 'distributor-external' => 'distributor',
        default => old('tier', 'affiliate'),
    };
    $presetChannel = match($preset) {
        'distributor-internal' => 'internal',
        'distributor-external' => 'external',
        default => old('channel', ''),
    };
    $title = match($preset) {
        'affiliate' => 'Tambah Affiliate',
        'distributor-internal' => 'Tambah Distributor Internal (FAFGEN)',
        'distributor-external' => 'Tambah Distributor External (Partner)',
        'distributor' => 'Tambah Distributor',
        default => 'Tambah Member Affiliate',
    };
    $description = match($preset) {
        'affiliate' => 'Affiliate baru mulai di level ' . \App\Services\AffiliateRates::levelName(\App\Services\AffiliateRates::startLevel()) . '. ' . \App\Services\AffiliateRates::summary(),
        'distributor-internal' => 'Buat distributor internal FAFGEN. Channel otomatis: FAFGEN. Komisi ' . \App\Services\AffiliateRates::format(\App\Services\AffiliateRates::distributorDirect()) . '% dari penjualan sendiri, ditambah override dari penjualan timnya.',
        'distributor-external' => 'Buat distributor external partner (Fajar/Hengky/Imelda). Pilih channel partner. Komisi ' . \App\Services\AffiliateRates::format(\App\Services\AffiliateRates::distributorDirect()) . '% dari penjualan sendiri, ditambah override dari penjualan timnya.',
        'distributor' => 'Buat akun distributor baru. Pilih Internal (FAFGEN) atau External (Fajar/Hengky/Imelda). Komisi ' . \App\Services\AffiliateRates::format(\App\Services\AffiliateRates::distributorDirect()) . '% dari penjualan sendiri, ditambah override dari penjualan timnya.',
        default => 'Buat akun baru dan daftarkan sebagai member affiliate.',
    };
    $isDistributorInternal = $preset === 'distributor-internal';
    $isDistributorExternal = $preset === 'distributor-external';
@endphp
<div class="panel max-w-2xl">
    <div class="mb-5">
        <h5 class="font-semibold text-lg dark:text-white-light">{{ $title }}</h5>
        <p class="text-sm text-gray-500 mt-1">{{ $description }}</p>
    </div>

    <form action="{{ route('admin.affiliates.store') }}" method="POST">
        @csrf
        <input type="hidden" name="preset" value="{{ $preset }}">
        <div class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-input" required>
                    @error('name')<span class="text-danger text-xs">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-input" required>
                    @error('email')<span class="text-danger text-xs">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">No. HP <span class="text-danger">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="form-input" required placeholder="628xxxxxxxxxx">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Password <span class="text-danger">*</span></label>
                    <input type="text" name="password" value="{{ old('password', \Illuminate\Support\Str::random(8)) }}" class="form-input" required>
                    <p class="text-xs text-gray-400 mt-1">Catat password ini untuk diberikan ke member.</p>
                </div>
            </div>

            {{-- Tier & Channel - Simplified based on preset --}}
            @if($isDistributorInternal || $isDistributorExternal || $preset === 'distributor')
                {{-- DISTRIBUTOR CREATE: Show tier & channel --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Level</label>
                        <input type="text" value="Distributor (Komisi {{ \App\Services\AffiliateRates::format(\App\Services\AffiliateRates::distributorDirect()) }}% dari penjualan sendiri + override tim)" class="form-input bg-gray-100" disabled>
                        <input type="hidden" name="tier" value="distributor">
                        <p class="text-xs text-blue-600 mt-1">ℹ️ Distributor = level tertinggi (tidak perlu atasan)</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Channel <span class="text-danger">*</span></label>
                        @if($isDistributorInternal)
                            <input type="text" value="🏢 Internal (FAFGEN Team)" class="form-input bg-gray-100" disabled>
                            <input type="hidden" name="channel" value="internal">
                        @elseif($isDistributorExternal)
                            <input type="text" value="🌍 External (Partner/Influencer)" class="form-input bg-gray-100" disabled>
                            <input type="hidden" name="channel" value="external">
                        @else
                            <select name="channel" class="form-select" required>
                                <option value="">— Pilih Channel —</option>
                                <option value="internal">🏢 Internal (FAFGEN Team)</option>
                                <option value="external">🌍 External (Partner/Influencer)</option>
                            </select>
                        @endif
                    </div>
                </div>
            @else
                {{-- AFFILIATE CREATE: Tier fixed, no channel dropdown (auto from parent) --}}
                <input type="hidden" name="tier" value="affiliate">
                <div class="panel p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 mb-4">
                    <p class="text-sm text-blue-700 dark:text-blue-300">
                        ℹ️ <strong>Level:</strong> otomatis dari penjualan satu periode. {{ \App\Services\AffiliateRates::summary() }}<br>
                        💡 <strong>Channel</strong> otomatis mengikuti parent distributor yang dipilih
                    </p>
                </div>
            @endif

            <div id="parentSection" {{ $presetTier === 'distributor' ? 'style=display:none;' : '' }}>
                <label class="block text-sm font-medium mb-1">Parent (Atasan) <span class="text-gray-400">(Opsional)</span></label>
                <select name="parent_id" id="parentSelect" class="form-select" onchange="handleParentChange(this)">
                    <option value="">— Tanpa Parent (Affiliate Mandiri) —</option>
                    <optgroup label="Distributor">
                        @foreach($distributors as $dist)
                        <option value="{{ $dist->id }}" data-channel="{{ $dist->channel }}" {{ old('parent_id') == $dist->id ? 'selected' : '' }}>
                            {{ $dist->user->name }} ({{ ucfirst($dist->channel ?? 'no channel') }})
                        </option>
                        @endforeach
                    </optgroup>
                </select>
                <p class="text-xs text-gray-400 mt-1">💡 Parent opsional. Pilih distributor jika affiliate ini di bawah distributor tertentu.</p>
                <p class="text-xs text-blue-600 mt-1" id="channelInfo" style="display:none;">
                    <svg class="w-3 h-3 inline" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                    Channel otomatis mengikuti parent: <strong id="channelValue"></strong>
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Catatan</label>
                <textarea name="notes" class="form-textarea" rows="2" placeholder="Catatan internal...">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="flex justify-end items-center mt-6 gap-3">
            <a href="{{ route('admin.affiliates.index') }}" class="btn btn-outline-danger">{{ __('messages.cancel') }}</a>
            <button type="submit" class="btn btn-primary">Tambah Member</button>
        </div>
    </form>
</div>

<script>
function handleTierChange(select) {
    const tier = select.value;
    const parentSection = document.getElementById('parentSection');
    const parentSelect = parentSection.querySelector('select[name="parent_id"]');
    const channelSelect = document.querySelector('select[name="channel"]');
    
    if (tier === 'distributor') {
        // Distributor = tier tertinggi, tidak boleh punya parent
        parentSection.style.display = 'none';
        parentSelect.value = '';
        // Enable channel select for distributor
        channelSelect.disabled = false;
    } else {
        // Affiliate - parent is optional
        parentSection.style.display = 'block';
        // Trigger parent change to auto-set channel if parent is selected
        if (parentSelect.value) {
            handleParentChange(parentSelect);
        }
    }
}

function handleParentChange(select) {
    const selectedOption = select.options[select.selectedIndex];
    const parentChannel = selectedOption.getAttribute('data-channel');
    const channelSelect = document.querySelector('select[name="channel"]');
    const channelInfo = document.getElementById('channelInfo');
    const channelValue = document.getElementById('channelValue');
    const tierSelect = document.getElementById('tierSelect');
    
    // Only auto-set channel if tier is affiliate (not distributor)
    if (tierSelect && tierSelect.value === 'affiliate' && parentChannel) {
        // Auto-set channel to match parent's channel
        channelSelect.value = parentChannel;
        channelSelect.disabled = true; // Disable manual change
        
        // Show info message
        channelInfo.style.display = 'block';
        channelValue.textContent = parentChannel === 'internal' ? '🏢 Internal (FAFGEN)' : '🌍 External (Partner)';
    } else if (!parentChannel || select.value === '') {
        // No parent selected or parent has no channel
        channelSelect.disabled = false;
        channelSelect.value = '';
        channelInfo.style.display = 'none';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    const tierSelect = document.getElementById('tierSelect');
    const parentSelect = document.getElementById('parentSelect');
    
    if (tierSelect) {
        handleTierChange(tierSelect);
    }
    
    // If parent already selected (e.g., from old() after validation error), trigger change
    if (parentSelect && parentSelect.value) {
        handleParentChange(parentSelect);
    }
});
</script>
@endsection
