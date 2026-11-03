@props(['title' => null, 'icon' => null])
 
<section class="tt-card">
    @if ($title)
        <header class="tt-card__head">
            @if ($icon)<i class="bi {{ $icon }}"></i>@endif
            <h3>{{ $title }}</h3>
            @isset($actions)
                <div class="tt-card__actions">{{ $actions }}</div>
            @endisset
        </header>
    @endif
    <div class="tt-card__body">
        {{ $slot }}
    </div>
</section>
 