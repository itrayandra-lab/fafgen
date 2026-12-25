{{-- Nonaktifkan / hapus permanen untuk affiliate maupun distributor (keduanya record Affiliate). --}}
@php $partnerName = $affiliate->user?->name ?? ''; @endphp
<div class="mt-4 p-3 rounded-lg border" style="background:#fef2f2;border-color:#fecaca;">
    @if($affiliate->status === 'active')
        <p class="text-xs font-semibold mb-2" style="color:#b91c1c;">⏸️ Nonaktifkan akun</p>
        <p class="text-xs text-gray-500 mb-2">
            Akses dashboard dan link-nya diblokir. Seluruh riwayat penjualan dan komisi tetap tersimpan dan terlihat di sini.
            Bisa diaktifkan lagi kapan saja.
        </p>
        <form action="{{ route('admin.affiliates.deactivate', $affiliate) }}" method="POST"
              onsubmit="return confirm('Nonaktifkan {{ addslashes($partnerName) }}?')">
            @csrf
            <button type="submit" class="btn btn-outline-warning w-full btn-sm">Nonaktifkan</button>
        </form>
    @else
        <p class="text-xs font-semibold mb-2" style="color:#b91c1c;">Akun ini {{ $affiliate->status === 'suspended' ? 'disuspend' : 'nonaktif' }}</p>
        <form action="{{ route('admin.affiliates.reactivate', $affiliate) }}" method="POST" class="mb-3">
            @csrf
            <button type="submit" class="btn btn-outline-primary w-full btn-sm">Aktifkan kembali</button>
        </form>

        <p class="text-xs font-semibold mb-1" style="color:#b91c1c;">🗑️ Hapus permanen</p>
        <p class="text-xs text-gray-500 mb-2">
            Tidak bisa dibatalkan. Komisi dan riwayatnya ikut terhapus, foto KTP dan selfie dihapus,
            dan KTP ini tidak bisa dipakai mendaftar lagi. Ketik nama <strong>{{ $partnerName }}</strong> untuk melanjutkan.
        </p>
        <form action="{{ route('admin.affiliates.destroy', $affiliate) }}" method="POST">
            @csrf
            @method('DELETE')
            <input type="text" name="confirm_name" class="form-control mb-2" placeholder="Ketik nama persis" autocomplete="off" required>
            <button type="submit" class="btn btn-danger w-full btn-sm">Hapus permanen</button>
        </form>
    @endif
</div>
