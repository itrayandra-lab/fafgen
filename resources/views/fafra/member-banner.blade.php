@if(\App\Services\Fafra\Plan::enabled() && auth()->check())
<header class="mb-hero" style="--photo:url('{{ asset('img/fafra/'.$photo.'.webp') }}')">
  <span>{{ $group }}</span>
  <h1>{{ $first }} <i>{{ $second }}</i></h1>
  <p>{{ $intro }}</p>
</header>
@endif
