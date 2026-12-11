@props(['status'])

@php
    // Maps every status / type label used in the design to a colour variant.
    $variants = [
        'ok'     => ['active', 'completed', 'confirmed', 'found', 'boarded', 'resolved', 'refunded'],
        'warn'   => ['pending', 'loading', 'on trip', 'unpaid', 'unassigned', 'standby', 'about to depart'],
        'bad'    => ['inactive', 'cancelled', 'urgent'],
        'info'   => ['on queue', 'departed', 'assigned', 'scheduled', 'service'],
        'purple' => ['lost'],
        'gray'   => ['maintenance'],
    ];

    $key = strtolower(trim($status));
    $variant = 'gray';
    foreach ($variants as $name => $labels) {
        if (in_array($key, $labels, true)) { $variant = $name; break; }
    }
@endphp

<span class="tt-badge tt-badge--{{ $variant }}">{{ $status }}</span>
