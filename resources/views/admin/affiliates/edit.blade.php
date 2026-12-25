@extends('admin.layouts.app')
@section('title', ($affiliate->tier === 'distributor' ? 'Edit Distributor' : 'Edit Affiliate') . ' — ' . $affiliate->user->name)
@section('content')
<div class="panel max-w-2xl">
    <div class="mb-5">
        <h5 class="font-semibold text-lg dark:text-white-light">
            {{ $affiliate->tier === 'distributor' ? 'Edit Distributor' : 'Edit Affiliate' }}
        </h5>
        <p class="text-sm text-gray-500 mt-1">{{ $affiliate->user->name }}</p>
    </div>

    <form action="{{ route('admin.affiliates.update', $affiliate) }}" method="POST">
        @csrf @method('PUT')
        <div class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $affiliate->user->name) }}" class="form-input" required>
                    @error('name')<span class="text-danger text-xs">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $affiliate->user->email) }}" class="form-input" required>
                    @error('email')<span class="text-danger text-xs">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Level</label>
                    <input type="text" value="{{ $affiliate->tier === 'distributor' ? 'Distributor' : 'Affiliate' }}" class="form-input bg-gray-100" disabled>
                    <input type="hidden" name="tier" value="{{ $affiliate->tier }}">
                    <p class="text-xs text-gray-400 mt-1">Level tidak dapat diubah di sini</p>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Diskon (%)</label>
                    <input type="number" name="discount_percent" value="{{ old('discount_percent', $affiliate->discount_percent) }}" class="form-input" min="0" max="100" step="0.5" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="active" {{ $affiliate->status === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ $affiliate->status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        <option value="suspended" {{ $affiliate->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>
            </div>

            @if($affiliate->tier === 'distributor')
                {{-- DISTRIBUTOR: Show channel selector --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Channel <span class="text-danger">*</span></label>
                    <select name="channel" class="form-select" required>
                        <option value="">— Pilih Channel —</option>
                        <option value="internal" {{ $affiliate->channel === 'internal' ? 'selected' : '' }}>🏢 Internal (FAFGEN Team)</option>
                        <option value="external" {{ $affiliate->channel === 'external' ? 'selected' : '' }}>🌍 External (Partner/Influencer)</option>
                    </select>
                    <p class="text-xs text-gray-400 mt-1">Channel distributor menentukan channel affiliate di bawahnya</p>
                </div>
            @else
                {{-- AFFILIATE: No channel selector, show parent only --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Parent (Atasan)</label>
                    <select name="parent_id" class="form-select">
                        <option value="">— Tanpa Parent (Mandiri) —</option>
                        <optgroup label="Distributor">
                            @foreach($distributors as $dist)
                            <option value="{{ $dist->id }}" {{ $affiliate->parent_id == $dist->id ? 'selected' : '' }}>
                                {{ $dist->user->name }} ({{ ucfirst($dist->channel ?? 'no channel') }})
                            </option>
                            @endforeach
                        </optgroup>
                    </select>
                    <p class="text-xs text-gray-400 mt-1">Channel affiliate otomatis mengikuti parent distributor</p>
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium mb-1">Catatan</label>
                <textarea name="notes" class="form-textarea" rows="2">{{ old('notes', $affiliate->notes) }}</textarea>
            </div>

            <div class="p-3 bg-gray-50 dark:bg-gray-800 rounded text-sm">
                <strong>Referral Code:</strong> <code>{{ $affiliate->referral_code }}</code><br>
                <strong>Link:</strong> <code class="text-xs break-all">{{ $affiliate->referral_link }}</code>
            </div>
        </div>

        <div class="flex justify-end items-center mt-6 gap-3">
            <a href="{{ route('admin.affiliates.index') }}" class="btn btn-outline-danger">{{ __('messages.cancel') }}</a>
            <button type="submit" class="btn btn-primary">{{ __('messages.save_changes') }}</button>
        </div>
    </form>
</div>
@endsection
