@extends('layouts.company')
@section('title', 'Online Booking List')

@section('content')
@php
    $peso = fn ($n) => '₱' . number_format($n, fmod($n, 1) ? 2 : 0);

    $kpis = [
        ['Total Sales',    'bi-currency-dollar',   $peso($t['sales'])],
        ['Total Bookings', 'bi-ticket-perforated', number_format($t['tickets'])],
        ['Total Paid',     'bi-check2-circle',     $peso($t['paid'])],
        ['Total Unpaid',   'bi-hourglass-split',   $peso($t['unpaid'])],
    ];
@endphp

@include('company._banner', [
    'title' => 'Online Booking List',
    'sub'   => 'Passenger bookings for your vehicles, with payment method and status.',
])

{{-- Period filter --}}
<div class="co-tabbar" style="margin-bottom:14px">
  <div class="co-tabs">
    @foreach($periods as $key => $label)
      <a class="co-tab {{ $period === $key ? 'is-active' : '' }}" href="{{ route('company.sales.index', ['period' => $key]) }}">
        <i class="bi bi-calendar3"></i> {{ $label }}{{ $key === 'all' ? '' : ' Report' }}
      </a>
    @endforeach
  </div>
</div>

{{-- KPI cards (same filter as the list below) --}}
<div class="co-kpis co-kpis--4">
  @foreach($kpis as [$label, $icon, $value])
    <div class="co-kpi">
      <span class="co-kpi__ico"><i class="bi {{ $icon }}"></i></span>
      <div class="co-kpi__label">{{ $label }}</div>
      <div class="co-kpi__value">{{ $value }}</div>
      <div class="co-kpi__sub">{{ $rangeText }}</div>
    </div>
  @endforeach
</div>

<section class="tt-card co-fees">
  <div class="tt-card__head" style="display:flex;align-items:center;gap:10px">
    <i class="bi bi-list-ul"></i>
    <h3 style="margin:0">Online Booking List</h3>
    <small class="co-muted">{{ $rangeText }}</small>
    <a href="{{ route('company.sales.cash') }}" class="tt-btn tt-btn--primary" style="margin-left:auto;height:36px;padding:0 14px">
      <i class="bi bi-cash-coin"></i> Passenger Payments
    </a>
  </div>

  <div class="tt-table-wrap">
    <table class="tt-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Date &amp; Time</th>
          <th>Passenger</th>
          <th>Route</th>
          <th>Vehicle</th>
          <th>Seat</th>
          <th>Amount</th>
          <th>Payment</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @forelse($bookings as $b)
          @php $v = $b->trip?->vehicle; @endphp
          <tr>
            <td><strong>{{ $bookings->firstItem() + $loop->index }}</strong></td>
            <td>{{ \Illuminate\Support\Carbon::parse($b->issued_at ?? $b->created_at)->format('M j, Y · h:i A') }}</td>
            <td>{{ $b->user?->name ?? '—' }}</td>
            <td>{{ $b->trip?->route ?? '—' }}</td>
            <td>{{ $v?->plate_no ?: ($v?->name ?? '—') }}</td>
            <td>{{ $b->seat_no ?? '—' }}</td>
            <td><strong>{{ $peso($b->price) }}</strong></td>
            <td>
              @if($b->pay_method === 'gcash')
                <span class="tt-badge" style="background:#e6f0ff;color:#0b5bd3"><i class="bi bi-phone"></i> GCash</span>
              @else
                <span class="tt-badge" style="background:#eef2f6;color:#334155"><i class="bi bi-cash"></i> Cash</span>
              @endif
            </td>
            <td>
              @if($b->is_paid)
                <span class="tt-badge tt-badge--ok">Paid</span>
              @else
                <span class="tt-badge tt-badge--warn">Unpaid</span>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="9" class="tt-empty">No bookings for this period.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if($bookings->hasPages() || $bookings->total() > 10)
    <div class="co-pager" style="display:flex;justify-content:space-between;align-items:center;margin-top:12px">
      <div>{{ $bookings->links() }}</div>
      @unless(request()->boolean('all'))
        <a href="{{ route('company.sales.index', ['period' => $period, 'all' => 1]) }}" class="co-backlink">View all</a>
      @endunless
    </div>
  @endif
</section>
@endsection