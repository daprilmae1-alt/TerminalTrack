@extends('layouts.company')
@section('title', 'Cancellations / Refunds')

@section('content')
@php
    $peso = fn ($n) => '₱' . number_format($n, fmod($n, 1) ? 2 : 0);

    $tabs = [
        'pending'  => ['Pending Refund', 'bi-hourglass-split'],
        'refunded' => ['Refunded',       'bi-check2-circle'],
        'all'      => ['All',            'bi-list-ul'],
    ];
@endphp

@include('company._banner', [
    'title' => 'Cancellations / Refunds',
    'sub'   => 'Passengers who cancelled their booking. Confirm here once you have refunded them.',
])

<div class="co-kpis co-kpis--4">
  <div class="co-kpi">
    <span class="co-kpi__ico"><i class="bi bi-hourglass-split"></i></span>
    <div class="co-kpi__label">Pending Refunds</div>
    <div class="co-kpi__value">{{ number_format($counts['pending']) }}</div>
    <div class="co-kpi__sub">Waiting for your confirmation</div>
  </div>
  <div class="co-kpi">
    <span class="co-kpi__ico"><i class="bi bi-cash-stack"></i></span>
    <div class="co-kpi__label">Amount to Refund</div>
    <div class="co-kpi__value">{{ $peso($owed) }}</div>
    <div class="co-kpi__sub">From pending cancellations</div>
  </div>
  <div class="co-kpi">
    <span class="co-kpi__ico"><i class="bi bi-check2-circle"></i></span>
    <div class="co-kpi__label">Refunded</div>
    <div class="co-kpi__value">{{ number_format($counts['refunded']) }}</div>
    <div class="co-kpi__sub">Already confirmed</div>
  </div>
  <div class="co-kpi">
    <span class="co-kpi__ico"><i class="bi bi-wallet2"></i></span>
    <div class="co-kpi__label">Total Refunded</div>
    <div class="co-kpi__value">{{ $peso($paidBack) }}</div>
    <div class="co-kpi__sub">Returned to passengers</div>
  </div>
</div>

<section class="tt-card co-fees">
  <div class="co-tabbar">
    <div class="co-tabs">
      @foreach($tabs as $key => [$label, $icon])
        <a class="co-tab {{ $filter === $key ? 'is-active' : '' }}" href="{{ route('company.refunds.index', ['status' => $key]) }}">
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
          <th>Ticket No.</th>
          <th>Passenger</th>
          <th>Contact</th>
          <th>Route</th>
          <th>Payment</th>
          <th>Cancelled On</th>
          <th>Refund Amount</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse($list as $b)
          @php $isRefunded = $b->status === 'refunded'; @endphp
          <tr>
            <td><strong>{{ $loop->iteration }}</strong></td>
            <td>{{ $b->ticket_no }}</td>
            <td>{{ $b->user?->name ?? $b->passenger_name }}</td>
            <td>{{ $b->user?->phone ?? '—' }}</td>
            <td>{{ $b->trip?->route ?? $b->route }}</td>
            <td>
              {{ $b->payment_method ?: ucfirst($b->pay_method) }}
              @if($b->payer_number)<br><small class="co-muted">{{ $b->payer_number }}</small>@endif
              @if($b->payment_reference)<br><small class="co-muted">Ref {{ $b->payment_reference }}</small>@endif
            </td>
            <td>{{ ($b->cancelled_at ?? $b->updated_at)->format('M j, Y · h:i A') }}</td>
            <td><strong>{{ $peso($b->price) }}</strong></td>
            <td>
              @if($isRefunded)
                <span class="tt-badge tt-badge--ok">Refunded</span>
                @if($b->refunded_at)<br><small class="co-muted">{{ $b->refunded_at->format('M j · h:i A') }}</small>@endif
              @else
                <span class="tt-badge tt-badge--warn">Pending</span>
              @endif
            </td>
              <td>
                @if($isRefunded)
                  <a href="{{ route('company.refunds.show', $b->id) }}" class="tt-btn" style="height:32px;padding:0 12px">
                    <i class="bi bi-eye"></i> View Proof
                  </a>
                @else
                  <a href="{{ route('company.refunds.show', $b->id) }}" class="tt-btn tt-btn--primary" style="height:32px;padding:0 12px">
                    <i class="bi bi-cash-coin"></i> Refund
                  </a>
                @endif
              </td>
            </td>
          </tr>
        @empty
          <tr><td colspan="10" class="tt-empty">
            @if($filter === 'refunded') No refunds confirmed yet.
            @elseif($filter === 'pending') No pending refunds. 🎉
            @else No cancelled bookings yet.
            @endif
          </td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection
