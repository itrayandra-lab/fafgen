<div class="br-slider">
<button type="button" class="br-nav prev" aria-label="Brand sebelumnya">&#8249;</button>
<div class="br-tiles">
  @foreach(config('brands') as $key => $b)
  <a class="br-tile" href="{{ route('brand.show', $key) }}" style="--brand:{{ $b['color'] }}">
    <img src="{{ asset('img/brand/'.$key.'.jpg') }}" alt="Produk {{ $b['name'] }}" loading="lazy">
    <div><h3>{{ $b['name'] }}</h3><p>{{ $b['tag'] }}</p><em>{{ $b['ready'] ? 'Belanja sekarang' : 'Segera hadir' }} &rarr;</em></div>
  </a>
  @endforeach
</div>
<button type="button" class="br-nav next" aria-label="Brand berikutnya">&#8250;</button>
</div>
<script>
(function () {
  var box = document.currentScript.previousElementSibling, row = box.querySelector('.br-tiles'), jeda = false;
  function geser(arah) {
    var kartu = row.firstElementChild.offsetWidth + 18, ujung = row.scrollWidth - row.clientWidth - 4;
    if (arah > 0 && row.scrollLeft >= ujung) row.scrollTo({left: 0, behavior: 'smooth'});
    else if (arah < 0 && row.scrollLeft <= 4) row.scrollTo({left: ujung, behavior: 'smooth'});
    else row.scrollBy({left: arah * kartu, behavior: 'smooth'});
  }
  box.querySelector('.prev').onclick = function () { geser(-1); };
  box.querySelector('.next').onclick = function () { geser(1); };
  ['pointerenter', 'focusin', 'touchstart'].forEach(function (e) { box.addEventListener(e, function () { jeda = true; }, {passive: true}); });
  ['pointerleave', 'focusout'].forEach(function (e) { box.addEventListener(e, function () { jeda = false; }); });
  if (!matchMedia('(prefers-reduced-motion: reduce)').matches) setInterval(function () { if (!jeda && !document.hidden) geser(1); }, 3800);
})();
</script>
