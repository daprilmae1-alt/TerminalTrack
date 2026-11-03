@props([
    'title',
    'subtitle' => null,
    // File inside public/images/banners/. Drop your own photos there;
    // when the file does not exist the built-in default.svg is used.
    'image' => 'bus.jpg',
])

@php
    $file = is_file(public_path('images/banners/' . $image)) ? $image : 'default.svg';
@endphp

<section class="tt-banner">
    <div class="tt-banner__img" style="background-image: url('{{ asset('images/banners/' . $file) }}')"></div>
    <h1>{{ $title }}</h1>
    @if ($subtitle)
        <p>{{ $subtitle }}</p>
    @endif
</section>