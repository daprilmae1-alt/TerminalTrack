@extends('layouts.company')
@section('title', 'Reports')

@section('content')
@php
    $peso  = fn ($n) => '₱' . number_format($n, 2);
    $short = fn ($n) => '₱' . ($n >= 1000 ? round($n / 1000, 1) . 'k' : round($n));
    $many  = count($rows) > 7;
    $dense = count($rows) > 14;
    $qs    = array_filter([
        'route' => $routeId,
        'from'  => $from->toDateString(),
        'to'    => $to->toDateString(),
    ]);

    $kpis = [
        ['Total Sales',     'bi-cart',      $peso($totals['sales'])],
        ['Terminal Fees',   'bi-receipt',   $peso($totals['fees'])],
        ['Trips Completed', 'bi-calendar3', number_format($totals['trips'])],
        ['Passengers',      'bi-person',    number_format($totals['passengers'])],
    ];

    // [title, subtitle, icon, link]
    $available = [
        ['Sales Report',         'Ticket sales per day and route',       'bi-cart',      route('company.reports.sales', $qs)],
        ['Trips Report',         'Departures, arrivals and status',      'bi-calendar3', route('company.standby.index')],
        ['Vehicles Report',      'Fleet list and trip counts',           'bi-bus-front', route('company.vehicles.index')],
        ['Staff Report',         'Assignments per driver and conductor', 'bi-person',    route('company.staff.index')],
    ];
@endphp

@include('company._banner', [
    'title' => 'Reports',
    'sub'   => 'Generate, review and export sales, trips and terminal fee reports.',
])

{{-- Filters: "Generate" opens the selected report on its own page --}}
<form method="GET" action="{{ route('company.reports.sales') }}" class="tt-card co-rp-filter co-card--spaced">
  <div class="co-rp-filter__row">
    <div class="tt-field">
      <label for="type">Report Type</label>
      <select id="type" name="type" class="tt-select">
        <option value="sales" selected>Sales Report</option>
        <option value="trips"    data-url="{{ route('company.standby.index') }}">Trips Report</option>
        <option value="vehicles" data-url="{{ route('company.vehicles.index') }}">Vehicles Report</option>
        <option value="staff"    data-url="{{ route('company.staff.index') }}">Staff Report</option>
      </select>
    </div>

    <div class="tt-field">
      <label for="route">Route</label>
      <select id="route" name="route" class="tt-select">
        <option value="">All Routes</option>
        @foreach($routes as $r)
          <option value="{{ $r->id }}" @selected((string) $routeId === (string) $r->id)>
            {{ $r->origin }}@if($r->destination ?? null) – {{ $r->destination }}@endif
          </option>
        @endforeach
      </select>
    </div>

    <div class="tt-field">
      <label for="from">From</label>
      <input id="from" name="from" type="date" class="tt-input" value="{{ $from->format('Y-m-d') }}">
    </div>

    <div class="tt-field">
      <label for="to">To</label>
      <input id="to" name="to" type="date" class="tt-input" value="{{ $to->format('Y-m-d') }}">
    </div>
  </div>

  <button type="submit" class="tt-btn tt-btn--primary"><i class="bi bi-search"></i> Generate</button>
</form>

{{-- KPI cards --}}
<div class="co-kpis co-kpis--4">
  @foreach($kpis as [$label, $icon, $value])
    <div class="co-rk">
      <span class="co-rk__ico"><i class="bi {{ $icon }}"></i></span>
      <div>
        <div class="co-rk__label">{{ $label }}</div>
        <div class="co-rk__value">{{ $value }}</div>
      </div>
    </div>
  @endforeach
</div>

{{-- Chart + available reports --}}
<div class="co-rp-grid">
  <section class="tt-card co-rp-chart">
    <div class="tt-card__head">
      <i class="bi bi-bar-chart"></i>
      <h3>Daily Sales</h3>
      <span class="co-rp-range">{{ $from->format('M j') }} – {{ $to->format('M j, Y') }}</span>
    </div>

    @if($totals['sales'] <= 0)
      <div class="tt-empty">No sales in this period.</div>
    @else
      <div class="co-bars {{ $dense ? 'co-bars--dense' : '' }}">
        @foreach($rows as $r)
          @php $h = $max > 0 ? max(3, (int) round($r['sales'] / $max * 100)) : 3; @endphp
          <div class="co-bars__col" title="{{ $r['date']->format('M j') }}: {{ $peso($r['sales']) }}">
            <div class="co-bars__track">
              <div class="co-bars__bar" style="height: {{ $h }}%;">
                <span class="co-bars__val">{{ $short($r['sales']) }}</span>
              </div>
            </div>
            <span class="co-bars__lbl">{{ $many ? $r['date']->format('n/j') : $r['date']->format('D') }}</span>
          </div>
        @endforeach
      </div>
    @endif
  </section>

  <section class="tt-card co-rp-avail">
    <div class="tt-card__head"><h3>Available Reports</h3></div>
    <div class="co-av-list">
      @foreach($available as [$title, $sub, $icon, $link])
        <a class="co-av" href="{{ $link }}">
          <span class="co-av__ico"><i class="bi {{ $icon }}"></i></span>
          <span class="co-av__txt"><strong>{{ $title }}</strong><small>{{ $sub }}</small></span>
          <i class="bi bi-chevron-right co-av__chev"></i>
        </a>
      @endforeach
    </div>
  </section>
</div>

@endsection