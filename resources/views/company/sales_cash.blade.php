@extends('layouts.company')
@section('title', 'Passenger Payments')

@section('content')
@php
    $peso = fn ($n) => '₱' . number_format($n, fmod($n, 1) ? 2 : 0);

    $tabs = [
        'unpaid' => ['Unpaid', 'bi-hourglass-split'],
        'paid'   => ['Paid',   'bi-check2-circle'],
        'all'    => ['All',    'bi-list-ul'],
    ];
@endphp

@include('company._banner', [
    'title' => 'Passenger Payments',
    'sub'   => 'Cash and GCash bookings. Mark them as paid once you have received the payment.',
])

{{-- KPI cards --}}
<div class="co-kpis co-kpis--4">
  <div class="co-kpi">
    <span class="co-kpi__ico"><i class="bi bi-hourglass-split"></i></span>
    <div class="co-kpi__label">Unpaid Passengers</div>
    <div class="co-kpi__value">{{ number_format($counts['unpaid']) }}</div>
    <div class="co-kpi__sub">Still to collect</div>
  </div>
  <div class="co-kpi">
    <span class="co-kpi__ico"><i class="bi bi-cash-stack"></i></span>
    <div class="co-kpi__label">Amount to Collect</div>
    <div class="co-kpi__value">{{ $peso($unpaidAmount) }}</div>
    <div class="co-kpi__sub">From unpaid bookings</div>
  </div>
  <div class="co-kpi">
    <span class="co-kpi__ico"><i class="bi bi-check2-circle"></i></span>
    <div class="co-kpi__label">Paid Passengers</div>
    <div class="co-kpi__value">{{ number_format($counts['paid']) }}</div>
    <div class="co-kpi__sub">Payment received</div>
  </div>
  <div class="co-kpi">
    <span class="co-kpi__ico"><i class="bi bi-wallet2"></i></span>
    <div class="co-kpi__label">Amount Collected</div>
    <div class="co-kpi__value">{{ $peso($paidAmount) }}</div>
    <div class="co-kpi__sub">All paid bookings</div>
  </div>
</div>

<section class="tt-card co-fees">
  <div class="co-tabbar">
    <div class="co-tabs">
      @foreach($tabs as $key => [$label, $icon])
        <a class="co-tab {{ $filter === $key ? 'is-active' : '' }}" href="{{ route('company.sales.cash', ['status' => $key]) }}">
          <i class="bi {{ $icon }}"></i> {{ $label }} ({{ $counts[$key] }})
        </a>
      @endforeach
    </div>
  </div>

  <div class="tt-table-wrap">
    <table class="tt-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Date &amp; Time</th>
          <th>Passenger</th>
          <th>Contact</th>
          <th>Route</th>
          <th>Vehicle</th>
          <th>Seat</th>
          <th>Amount</th>
          <th>Payment</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse($list as $b)
          @php
              $v       = $b->trip?->vehicle;
              $isGcash = strtolower((string) $b->payment_method) === 'gcash';
          @endphp
          <tr>
            <td><strong>{{ $loop->iteration }}</strong></td>
            <td>{{ \Illuminate\Support\Carbon::parse($b->issued_at ?? $b->created_at)->format('M j, Y · h:i A') }}</td>
            <td>{{ $b->user?->name ?? '—' }}</td>
            <td>{{ $b->user?->phone ?? '—' }}</td>
            <td>{{ $b->trip?->route ?? '—' }}</td>
            <td>{{ $v?->plate_no ?: ($v?->name ?? '—') }}</td>
            <td>{{ $b->seat_no ?? '—' }}</td>
            <td><strong>{{ $peso($b->price) }}</strong></td>
            <td>
              <strong>{{ $b->payment_method ?: '—' }}</strong>
              @if($isGcash)
                @if($b->payment_reference)
                  <br><small class="co-muted">Ref: {{ $b->payment_reference }}</small>
                @endif
                @if($b->payment_proof)
                  <br><small><a href="{{ asset('storage/' . $b->payment_proof) }}" target="_blank" rel="noopener">View screenshot</a></small>
                @endif
              @endif
            </td>
            <td>
              @if($b->is_paid)
                <span class="tt-badge tt-badge--ok">Paid</span>
                @if($b->paid_at)
                  <br><small class="co-muted">{{ $b->paid_at->format('M j · h:i A') }}</small>
                @endif
              @else
                <span class="tt-badge tt-badge--warn">Unpaid</span>
              @endif
            </td>
            <td>
              <form method="POST" action="{{ route('company.sales.payment', $b->id) }}"
                    onsubmit="return confirm('{{ $b->is_paid ? 'Mark this booking as UNPAID?' : ($isGcash ? 'Did you confirm that the GCash payment was received?' : 'Confirm that the passenger paid in cash?') }}')">
                @csrf
                @method('PATCH')
                @if($b->is_paid)
                  <input type="hidden" name="action" value="unpaid">
                  <button type="submit" class="tt-btn" style="height:32px;padding:0 12px">
                    <i class="bi bi-arrow-counterclockwise"></i> Undo
                  </button>
                @else
                  <input type="hidden" name="action" value="paid">
                  <button type="submit" class="tt-btn tt-btn--primary" style="height:32px;padding:0 12px">
                    <i class="bi bi-check2"></i> Mark as Paid
                  </button>
                @endif
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="11" class="tt-empty">
            @if($filter === 'paid') No paid bookings yet.
            @elseif($filter === 'unpaid') No unpaid bookings. 🎉
            @else No bookings yet.
            @endif
          </td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="tt-form-actions tt-form-actions--start" style="margin-top:14px">
    <a href="{{ route('company.sales.index') }}" class="tt-btn tt-btn--soft"><i class="bi bi-arrow-left"></i> Back to Online Booking List</a>
  </div>
</section>
@endsection