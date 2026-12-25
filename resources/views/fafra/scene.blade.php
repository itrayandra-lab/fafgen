@php($file = "img/fafra/{$name}.webp")
@if(file_exists(public_path($file)))
  {{-- foto latar penuh; kolom visual hanya memberi ruang agar teks tidak menimpa wajah --}}
  <div class="bg {{ $side ?? 'right' }} n-{{ $name }}">
    <div class="art">
      <img src="{{ asset($file) }}?v={{ filemtime(public_path($file)) }}" alt="" @if($name !== 'hero-1') loading="lazy" @endif>
      @isset($podium)
        <div class="podium">@foreach($podium as $item => $height)<img src="{{ asset("img/stage/{$item}.webp") }}" alt="" style="height:{{ $height }}%" loading="lazy">@endforeach</div>
      @endisset
    </div>
  </div>
  <div class="visual space">
    @foreach($tags ?? [] as $i => [$title, $text])<div class="tag glass {{ ['a', 'b'][$i] }}"><b>{{ $title }}</b>{{ $text }}</div>@endforeach
  </div>
@else
  <div class="visual">
    <div class="scene" aria-hidden="true">
      <div class="arch"></div><div class="plinth"></div>
      <div class="items">@foreach($items as $item => $height)<img src="{{ asset("img/stage/{$item}.webp") }}" alt="" style="height:{{ $height }}%">@endforeach</div>
      <i class="orb a"></i><i class="orb b"></i><i class="orb c"></i>
      @foreach($tags ?? [] as $i => [$title, $text])<div class="tag glass {{ ['a', 'b'][$i] }}"><b>{{ $title }}</b>{{ $text }}</div>@endforeach
    </div>
  </div>
@endif
