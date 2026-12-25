@extends('layouts.store')

@section('title', 'Upgrade ke Dropshipper - FAFGEN')

@push('styles')
<style>
.upgrade-container {
    max-width: 600px;
    margin: 40px auto;
    padding: 0 20px;
}
.upgrade-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 24px rgba(0,0,0,0.08);
    overflow: hidden;
}
.upgrade-header {
    background: linear-gradient(135deg, #a57c36 0%, #d9b56b 100%);
    color: #fff;
    padding: 32px;
    text-align: center;
}
.upgrade-header h1 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 8px;
}
.upgrade-header p {
    font-size: 14px;
    opacity: 0.9;
}
.upgrade-body {
    padding: 32px;
}
.info-box {
    background: #f8f1de;
    border: 1px solid #e6dcc6;
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 24px;
    display: flex;
    gap: 12px;
}
.info-box i {
    color: #a57c36;
    font-size: 20px;
}
.info-box p {
    font-size: 13px;
    color: #765717;
    line-height: 1.5;
}
.form-group {
    margin-bottom: 20px;
}
.form-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 6px;
}
.form-group input,
.form-group select {
    width: 100%;
    padding: 12px 16px;
    font-size: 14px;
    border: 1.5px solid #e5e7eb;
    border-radius: 10px;
    background: #fff;
    color: #1f2937;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #a57c36;
    box-shadow: 0 0 0 4px rgba(165,124,54,0.1);
}
.btn-upgrade {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #a57c36, #765717);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.2s, box-shadow 0.2s;
}
.btn-upgrade:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(165,124,54,0.3);
}
.benefits {
    margin-top: 24px;
    padding-top: 24px;
    border-top: 1px solid #e5e7eb;
}
.benefits h3 {
    font-size: 14px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 12px;
}
.benefits ul {
    list-style: none;
    padding: 0;
    margin: 0;
}
.benefits li {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    color: #6b7280;
    padding: 6px 0;
}
.benefits li i {
    color: #a57c36;
}
</style>
@endpush

@section('content')
<div class="upgrade-container">
    <div class="upgrade-card">
        <div class="upgrade-header">
            <h1><i class="fa fa-rocket"></i> Upgrade ke Dropshipper</h1>
            <p>Mulai jualan produk FAFGEN tanpa perlu stok barang</p>
        </div>
        <div class="upgrade-body">
            @if(session('info'))
            <div class="alert alert-info" style="background:#f3e9cf;border:1px solid #93c5fd;color:#765717;border-radius:10px;padding:12px 16px;margin-bottom:20px;">
                <i class="fa fa-info-circle"></i> {{ session('info') }}
            </div>
            @endif

            <div class="info-box">
                <i class="fa fa-user-circle"></i>
                <div>
                    <p><strong>Akun:</strong> {{ auth()->user()->name }}</p>
                    <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                    <p style="margin-top:4px;font-size:12px;color:#765717;">
                        <i class="fa fa-check-circle"></i> Anda sudah login sebagai {{ auth()->user()->isAffiliate() ? 'Affiliate' : 'Member' }}
                    </p>
                </div>
            </div>

            <form action="{{ route('dropship.upgrade') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="store_name">Nama Toko Online</label>
                    <input type="text" id="store_name" name="store_name" placeholder="Contoh: Toko Cantik Shop" required value="{{ old('store_name') }}">
                    @error('store_name')
                    <span style="color:#dc2626;font-size:12px;margin-top:4px;display:block;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="platform">Platform Jualan</label>
                    <select id="platform" name="platform" required>
                        <option value="">-- Pilih Platform --</option>
                        <option value="tiktok" {{ old('platform') == 'tiktok' ? 'selected' : '' }}>TikTok Shop</option>
                        <option value="shopee" {{ old('platform') == 'shopee' ? 'selected' : '' }}>Shopee</option>
                        <option value="instagram" {{ old('platform') == 'instagram' ? 'selected' : '' }}>Instagram</option>
                        <option value="lainnya" {{ old('platform') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('platform')
                    <span style="color:#dc2626;font-size:12px;margin-top:4px;display:block;">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-upgrade">
                    <i class="fa fa-paper-plane"></i> Daftar Jadi Dropshipper
                </button>
            </form>

            <div class="benefits">
                <h3>Keuntungan jadi Dropshipper:</h3>
                <ul>
                    <li><i class="fa fa-check-circle"></i> Diskon hingga 15% untuk dropshipper</li>
                    <li><i class="fa fa-check-circle"></i> Tidak perlu stok barang</li>
                    <li><i class="fa fa-check-circle"></i> Proses order & kirim dari FAFGEN</li>
                    <li><i class="fa fa-check-circle"></i> Bisa jual di TikTok, Shopee, Instagram</li>
                    <li><i class="fa fa-check-circle"></i> Support dari tim FAFGEN</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
