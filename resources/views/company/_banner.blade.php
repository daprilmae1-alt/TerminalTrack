{{-- Usage: @include('company._banner', ['title' => 'My Vehicles', 'sub' => 'Short description']) --}}
<section class="co-hero">
  <div class="co-hero__img" style="background-image:url('{{ asset('images/banners/default.svg') }}')"></div>
  <div class="co-hero__text">
    <h1>{{ $title }}</h1>
    @if(!empty($sub))<p>{{ $sub }}</p>@endif
  </div>
</section>