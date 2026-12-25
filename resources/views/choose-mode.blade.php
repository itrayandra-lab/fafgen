@extends('layouts.choose-mode')
@section('title', 'Pilih Mode Masuk — FAFGEN')
@section('content')

<div style="width:100%;max-width:560px;padding:24px;">
  <div style="text-align:center;margin-bottom:36px;">
    <h2 style="font-size:28px;font-weight:800;margin-bottom:10px;color:#0f172a;">
      Halo, {{ auth()->user()->name }}! 👋
    </h2>
    <p style="font-size:16px;color:#64748b;line-height:1.6;">
      Akun kamu memiliki lebih dari satu profile. Pilih mode yang ingin kamu gunakan untuk sesi ini.
    </p>
  </div>

  <form method="POST" action="{{ route('choose-mode.select') }}" id="chooseForm">
    @csrf
    <input type="hidden" name="mode" id="selectedMode" value="">

    <div style="display:flex;flex-direction:column;gap:20px;">
      @foreach($profiles as $key => $profile)
      <button type="button" onclick="selectMode('{{ $key }}')"
        style="background:{{ $profile['bg'] }};border:2.5px solid {{ $profile['color'] }}30;border-radius:20px;padding:28px 24px;text-align:center;cursor:pointer;transition:all 0.25s;width:100%;position:relative;"
        onmouseover="this.style.borderColor='{{ $profile['color'] }}';this.style.transform='translateY(-3px)';this.style.boxShadow='0 10px 30px {{ $profile['color'] }}20';"
        onmouseout="this.style.borderColor='{{ $profile['color'] }}30';this.style.transform='translateY(0)';this.style.boxShadow='none';">
        <div style="font-size:48px;margin-bottom:12px;">{{ $profile['icon'] }}</div>
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:{{ $profile['color'] }};margin-bottom:6px;">{{ $profile['badge'] }}</div>
        <div style="font-size:20px;font-weight:800;margin-bottom:6px;color:#0f172a;">{{ $profile['label'] }}</div>
        <div style="font-size:14px;color:#64748b;margin-bottom:16px;">{{ $profile['desc'] }}</div>
        <div style="display:inline-flex;align-items:center;gap:6px;background:{{ $profile['color'] }};color:#fff;padding:10px 20px;border-radius:10px;font-size:13px;font-weight:700;">
          Masuk sebagai {{ $profile['label'] }}
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </div>
      </button>
      @endforeach
    </div>
  </form>

  @if(session('error'))
  <div style="background:#fef2f2;border:1px solid #fca5a5;border-radius:12px;padding:14px 18px;margin-top:20px;text-align:center;color:#dc2626;font-size:14px;">
    {{ session('error') }}
  </div>
  @endif
</div>

<script>
function selectMode(mode) {
  document.getElementById('selectedMode').value = mode;
  document.getElementById('chooseForm').submit();
}
</script>

@endsection
