@extends('layouts.company')
@section('title', 'Dashboard')

@section('content')
@php
    use Illuminate\Support\Facades\Route as R;

    $cards = [
        ['bi-bus-front-fill', 'Total Vehicles', $stats['vehicles'],    'green'],
        ['bi-geo-alt',        'Total Routes',   $stats['routes'],      'blue'],
        ['bi-people-fill',    'Total Staff',    $stats['staff'],       'green'],
        ['bi-calendar3',      "Today's Trips",  $stats['trips_today'], 'blue'],
    ];

    // ---- Sales chart geometry ----
    $vals   = $weekly['values'];
    $labels = $weekly['labels'];
    $maxV   = max($vals) ?: 0;
    $raw    = max($maxV / 4, 1);
    $mag    = 10 ** floor(log10($raw));
    $step   = $maxV > 0
        ? (int) (collect([1, 2, 5, 10])->map(fn ($m) => $m * $mag)->first(fn ($s) => $s >= $raw))
        : 250;
    $top    = $step * 4;
    $L = 62; $R = 540; $T = 20; $B = 250;
    $w = $R - $L; $h = $B - $T;
    $pts = [];
    foreach ($vals as $i => $v) {
        $pts[] = [$L + 20 + ($w - 40) * $i / 6, $B - $h * ($v / $top)];
    }
    $line = implode(' ', array_map(fn ($p) => round($p[0], 1) . ',' . round($p[1], 1), $pts));
    $area = round($pts[0][0], 1) . ',' . $B . ' ' . $line . ' ' . round($pts[6][0], 1) . ',' . $B;
    $fmt  = fn ($n) => $n >= 1000 ? rtrim(rtrim(number_format($n / 1000, 1), '0'), '.') . 'k' : $n;
@endphp

{{-- Hero --}}
<section class="co-hero" style="background:#0a3f8f url('{{ asset('images/banner-bus.jpg') }}') right center/auto 100% no-repeat;">
  <div class="co-hero__text">
    <h1>Dashboard</h1>
    <p>Welcome to TerminalTrack Transport Management System</p>
  </div>
</section>

{{-- Stat cards --}}
<div class="co-stats">
  @foreach($cards as [$icon, $label, $value, $color])
    <div class="co-stat co-stat--{{ $color }}">
      <i class="bi {{ $icon }} co-stat__ico"></i>
      <div>
        <div class="co-stat__label">{{ $label }}</div>
        <div class="co-stat__value">{{ $value }}</div>
      </div>
    </div>
  @endforeach
</div>

<div class="co-grid">

  {{-- Upcoming trips --}}
  <section class="co-card">
    <div class="co-card__head">
      <span class="co-card__ico"><i class="bi bi-bus-front-fill"></i></span>
      <h3>Upcoming Trips</h3>
      <a class="co-link" href="{{ R::has('company.standby.index') ? route('company.standby.index') : '#' }}">View All <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="co-table-wrap">
      <table class="co-table">
        <thead>
          <tr><th>Trip No.</th><th>Route</th><th>Departure Time</th><th class="ta-c">Status</th></tr>
        </thead>
        <tbody>
          @forelse($trips as $trip)
            <tr>
              <td>TRP-{{ str_pad($trip->id, 3, '0', STR_PAD_LEFT) }}</td>
              <td>{{ $trip->route }}</td>
              <td>{{ \Carbon\Carbon::parse($trip->departure_time)->format('h:i A') }}</td>
              <td class="ta-c">@include('company._badge', ['s' => $trip->status])</td>
            </tr>
          @empty
            <tr><td colspan="4" class="co-empty">No upcoming trips today.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  {{-- Sales overview --}}
  <section class="co-card">
    <div class="co-card__head">
      <span class="co-card__ico"><i class="bi bi-bar-chart-fill"></i></span>
      <h3>Sales Overview</h3>
      <a class="co-link" href="{{ R::has('company.reports.index') ? route('company.reports.index') : (R::has('company.sales.index') ? route('company.sales.index') : '#') }}">View Report <i class="bi bi-arrow-right"></i></a>
    </div>

    <svg class="co-chart" viewBox="0 0 560 290" role="img" aria-label="Weekly sales">
      {{-- horizontal grid + y labels --}}
      @for($i = 0; $i <= 4; $i++)
        @php $gy = $B - $h * $i / 4; @endphp
        <line x1="{{ $L }}" y1="{{ $gy }}" x2="{{ $R }}" y2="{{ $gy }}" class="co-chart__grid"/>
        <text x="{{ $L - 10 }}" y="{{ $gy + 4 }}" text-anchor="end" class="co-chart__txt">{{ $fmt($step * $i) }}</text>
      @endfor

      {{-- vertical grid + x labels --}}
      @foreach($pts as $i => $p)
        <line x1="{{ round($p[0], 1) }}" y1="{{ $T }}" x2="{{ round($p[0], 1) }}" y2="{{ $B }}" class="co-chart__grid"/>
        <text x="{{ round($p[0], 1) }}" y="{{ $B + 24 }}" text-anchor="middle" class="co-chart__txt">{{ $labels[$i] }}</text>
      @endforeach

      <polygon points="{{ $area }}" class="co-chart__area"/>
      <polyline points="{{ $line }}" class="co-chart__line"/>
      @foreach($pts as $p)
        <circle cx="{{ round($p[0], 1) }}" cy="{{ round($p[1], 1) }}" r="4.5" class="co-chart__dot"/>
      @endforeach
    </svg>
  </section>

</div>
@include('company._announcements')
@endsection