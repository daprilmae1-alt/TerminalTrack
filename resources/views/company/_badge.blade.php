@php
    $key = \Illuminate\Support\Str::of($s)->lower()->replace([' ', '_'], '-')->toString();

    // status value => pill color
    $colors = [
        'on-time'         => 'green',
        'departed'        => 'green',
        'boarding'        => 'green',
        'about-to-depart' => 'green',
        'active'          => 'green',
        'available'       => 'green',
        'scheduled'       => 'blue',
        'standby'         => 'yellow',
        'maintenance'     => 'yellow',
        'cancelled'       => 'red',
        'inactive'        => 'red',
    ];

    // status value => label shown
    $labels = [
        'on-time'         => 'On Time',
        'about-to-depart' => 'About to depart',
    ];

    $color = $colors[$key] ?? 'blue';
    $text  = $labels[$key] ?? \Illuminate\Support\Str::of($s)->replace('_', ' ')->ucfirst();
@endphp
<span class="co-pill co-pill--{{ $color }}">{{ $text }}</span>