@extends('layouts.store')
@section('title', 'Request Sampel Produk')

@push('styles')
<style>
.sample-page{padding:24px 0 80px;min-height:80vh;font-family:'Inter','Poppins',sans-serif;background:#f5f7fa}
.sample-container{max-width:700px;margin:0 auto;padding:0 16px}
.sample-header{margin-bottom:24px}
.sample-header h1{font-size:22px;font-weight:800;color:#17140f;margin-bottom:6px}
.sample-header p{font-size:13px;color:#6b7280;line-height:1.6}
.sample-card{background:#fff;border-radius:16px;padding:24px;margin-bottom:20px;box-shadow:0 2px 8px rgba(0,0,0,0.04);border:1px solid #f0f0f0}
.sample-card h3{font-size:15px;font-weight:700;color:#17140f;margin-bottom:16px;display:flex;align-items:center;gap:8px}

/* Form */
.form-group{margin-bottom:16px}
.form-group label{display:block;font-size:12px;font-weight:600;color:#374151;margin-bottom:6px}
.form-group .form-control{width:100%;padding:12px 14px;border:1px solid #e5e7eb;border-radius:10px;font-size:13px;transition:border-color 0.2s;background:#fff}
.form-group .form-control:focus{outline:none;border-color:#a57c36;box-shadow:0 0 0 3px rgba(165,124,54,0.1)}
.form-group select.form-control{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath d='M6 8L1 3h10z' fill='%236b7280'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 14px center}
.form-group textarea.form-control{resize:vertical;min-height:80px}
.form-group .form-hint{font-size:11px;color:#9ca3af;margin-top:4px}
.form-error{font-size:11px;color:#dc2626;margin-top:4px}

.btn-submit{width:100%;padding:14px;border:none;border-radius:12px;font-size:14px;font-weight:700;color:#fff;background:linear-gradient(135deg,#17140f,#0f3460);cursor:pointer;transition:all 0.2s}
.btn-submit:hover{transform:translateY(-1px);box-shadow:0 4px 12px rgba(26,26,46,0.3)}

/* Flash */
.sample-flash{padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px;display:flex;align-items:center;gap:8px}
.sample-flash.success{background:#d1fae5;color:#065f46;border:1px solid #6ee7b7}
.sample-flash.error{background:#fee2e2;color:#991b1b;border:1px solid #fca5a5}

/* History Table */
.history-table{width:100%;border-collapse:collapse;font-size:12px}
.history-table th{text-align:left;padding:10px 12px;background:#f8f9fa;color:#6b7280;font-weight:600;font-size:10px;text-transform:uppercase;letter-spacing:0.5px;border-bottom:1px solid #eee;white-space:nowrap}
.history-table td{padding:10px 12px;border-bottom:1px solid #f5f5f5;vertical-align:middle}
.table-scroll{overflow-x:auto;-webkit-overflow-scrolling:touch}

/* Status badges */
.badge{display:inline-flex;align-items:center;padding:3px 10px;border-radius:12px;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.3px}
.badge-pending{background:#fef3c7;color:#d97706}
.badge-approved{background:#d1fae5;color:#765717}
.badge-rejected{background:#fee2e2;color:#dc2626}
.badge-shipped{background:#dbeafe;color:#765717}

.back-link{display:inline-flex;align-items:center;gap:6px;font-size:13px;color:#6b7280;text-decoration:none;margin-bottom:16px;font-weight:500}
.back-link:hover{color:#17140f}

@media(min-width:768px){
  .sample-page{padding:40px 0 60px}
}
</style>
@endpush

@section('content')
<section class="sample-page">
  <div class="sample-container">

    <a href="{{ route('affiliate.dashboard') }}" class="back-link">← Kembali ke Dashboard</a>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="sample-flash success">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="sample-flash error">❌ {{ session('error') }}</div>
    @endif

    {{-- Header --}}
    <div class="sample-header">
      <h1>📦 Request Sampel Produk</h1>
      <p>Ajukan sampel produk untuk mendukung promosi kamu. Kami akan review dan kirimkan jika disetujui.</p>
    </div>

    {{-- Form --}}
    <div class="sample-card">
      <h3>📝 Formulir Permintaan</h3>
      <form action="{{ route('affiliate.sample-request.submit') }}" method="POST">
        @csrf

        <div class="form-group">
          <label>Pilih Produk *</label>
          <select name="product_id" class="form-control" required>
            <option value="">— Pilih produk —</option>
            @foreach($products as $product)
            <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>{{ $product->name }}</option>
            @endforeach
          </select>
          @error('product_id')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
          <label>Jumlah Sampel *</label>
          <input type="hidden" name="quantity" value="1">
          <input type="text" class="form-control" value="1 pcs" disabled readonly>
          <div class="form-hint">Maksimal 1 pcs sampel per produk.</div>
        </div>

        <div class="form-group">
          <label>Alasan Request *</label>
          <textarea name="reason" class="form-control" placeholder="Jelaskan kenapa kamu butuh sampel ini dan bagaimana rencana promosimu" required>{{ old('reason') }}</textarea>
          <div class="form-hint">Maks. 500 karakter. Semakin detail alasan, semakin besar peluang disetujui.</div>
          @error('reason')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
          <label>Alamat Pengiriman *</label>
          <textarea name="shipping_address" class="form-control" placeholder="Alamat lengkap untuk pengiriman sampel" required>{{ old('shipping_address') }}</textarea>
          @error('shipping_address')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn-submit">{{ __('messages.sample_request_send') }}</button>
      </form>
    </div>

    {{-- History --}}
    <div class="sample-card">
      <h3>📋 Riwayat Permintaan</h3>
      @if($myRequests->isNotEmpty())
      <div class="table-scroll">
        <table class="history-table">
          <thead>
            <tr>
              <th>Produk</th>
              <th>Qty</th>
              <th>Status</th>
              <th>Tanggal</th>
              <th>Catatan Admin</th>
            </tr>
          </thead>
          <tbody>
            @foreach($myRequests as $req)
            <tr>
              <td><strong>{{ $req->product->name ?? '-' }}</strong></td>
              <td>{{ $req->quantity }}</td>
              <td>
                <span class="badge badge-{{ $req->status }}">
                  {{ $req->status === 'pending' ? '⏳ Pending' : '' }}
                  {{ $req->status === 'approved' ? '✅ Disetujui' : '' }}
                  {{ $req->status === 'rejected' ? '❌ Ditolak' : '' }}
                  {{ $req->status === 'shipped' ? '🚚 Dikirim' : '' }}
                </span>
              </td>
              <td>{{ $req->created_at->format('d M Y') }}</td>
              <td>{{ $req->admin_notes ?? '-' }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @else
      <p style="text-align:center;color:#9ca3af;padding:20px 0;font-size:13px;">{{ __('messages.no_sample_requests') }}.</p>
      @endif
    </div>

  </div>
</section>
@endsection
