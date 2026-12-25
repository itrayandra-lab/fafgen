{{-- Deskripsi produk yang sudah ditata. Variabel: $blocks (hasil App\Support\ProductDescription::parse). Semua teks di-escape. --}}
@once
<style>
.pdx{font-size:15px;line-height:1.7;color:#374151;max-width:820px}
.pdx p{margin:0 0 12px}
.pdx p.lead{font-size:16px;color:#1f2937}
.pdx-h{display:flex;align-items:center;gap:8px;margin:26px 0 10px;padding-left:12px;border-left:4px solid #cfa95e;font-size:16px;font-weight:700;line-height:1.35;color:#17140f}
.pdx-h:first-child{margin-top:0}
.pdx-list{list-style:none;margin:0 0 6px;padding:0}
.pdx-list li{position:relative;display:flex;gap:10px;align-items:flex-start;padding:7px 0;line-height:1.6;border-bottom:1px solid #f3f4f6}
.pdx-list li:last-child{border-bottom:0}
.pdx-list .ic{flex:none;width:22px;text-align:center;font-weight:700;line-height:1.6}
.pdx-list .ic.dot::before{content:'';display:inline-block;width:6px;height:6px;border-radius:50%;background:#a57c36;vertical-align:middle}
.pdx-list .ic.check{color:#a57c36}
.pdx-list .ic.cross{color:#ef4444}
.pdx-list .ic.num{flex:none;width:24px;height:24px;margin-top:2px;border-radius:50%;background:#17140f;color:#fff;font-size:12px;line-height:24px}
.pdx-list b{color:#1f2937}
@media (max-width:480px){.pdx{font-size:14px}.pdx p.lead{font-size:15px}.pdx-h{font-size:15px}}
</style>
@endonce
<div class="pdx">
  @foreach($blocks as $b)
    @if($b['type'] === 'heading')
      <div class="pdx-h">@if($b['icon'])<span aria-hidden="true">{{ $b['icon'] }}</span>@endif<span>{{ $b['text'] }}</span></div>
    @elseif($b['type'] === 'list')
      <ul class="pdx-list">
        @foreach($b['items'] as $n => $it)
          <li>
            @if(!empty($b['ordered']))<span class="ic num">{{ ($b['start'] ?? 1) + $n }}</span>
            @elseif($it['kind'] === 'check')<span class="ic check">✓</span>
            @elseif($it['kind'] === 'cross')<span class="ic cross">✕</span>
            @elseif($it['kind'] === 'emoji' && $it['icon'])<span class="ic" aria-hidden="true">{{ $it['icon'] }}</span>
            @else<span class="ic dot"></span>@endif
            <span>@if($it['label'])<b>{{ $it['label'] }}</b> @endif{{ $it['text'] }}</span>
          </li>
        @endforeach
      </ul>
    @else
      <p class="{{ $loop->first ? 'lead' : '' }}">{{ $b['text'] }}</p>
    @endif
  @endforeach
</div>
