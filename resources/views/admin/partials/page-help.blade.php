{{-- Panduan singkat per halaman (isi di config/admin-help.php). Buka/tutupnya diingat per halaman di browser admin. --}}
@php $__help = config('admin-help')[Route::currentRouteName()] ?? null; @endphp
@if($__help)
<details class="rl-help" open data-help="{{ Route::currentRouteName() }}">
    <summary>
        <span class="rl-help-q">?</span>
        <span>Cara pakai halaman ini: <span style="font-weight:400;">{{ $__help['apa'] }}</span></span>
        <span class="rl-help-toggle"></span>
    </summary>
    <ol>
        @foreach($__help['langkah'] as $__step)
            <li>{{ $__step }}</li>
        @endforeach
    </ol>
</details>
<script>
(function () {
    var d = document.currentScript.previousElementSibling, k = 'rl-help:' + d.dataset.help;
    try { if (localStorage.getItem(k) === 'closed') d.open = false; } catch (e) {}
    d.addEventListener('toggle', function () { try { localStorage.setItem(k, d.open ? 'open' : 'closed'); } catch (e) {} });
})();
</script>
@endif
