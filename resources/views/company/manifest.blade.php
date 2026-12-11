@extends('layouts.company')
@section('title', 'Passenger manifest')

@section('content')
<p style="margin:6px 0 12px"><a href="{{ route('company.standby.index') }}" class="co-link"><i class="bi bi-arrow-left"></i> Back to Standby & Boarding</a></p>

<div class="tt-card">
  <div class="tt-card__head">
    <i class="bi bi-list-ul"></i>
    <h3>Passenger manifest — T-{{ str_pad($trip->id, 3, '0', STR_PAD_LEFT) }} · {{ $trip->route }} · {{ $trip->vehicle->name ?? '—' }}</h3>
  </div>
  <div class="tt-table-wrap">
    <table class="tt-table">
      <thead><tr><th>Seat</th><th>Ticket</th><th>Passenger</th><th>Boarded</th></tr></thead>
      <tbody>
        @forelse($tickets as $t)
          <tr>
            <td>{{ $t->seat_no ?? '—' }}</td>
            <td>{{ $t->ticket_no }}</td>
            <td>{{ $t->passenger_name }}</td>
            <td>
              @if($t->boarded_at)
                <span class="tt-badge tt-badge--ok">{{ \Carbon\Carbon::parse($t->boarded_at)->format('g:i A') }}</span>
              @else
                <span class="co-muted">Not yet</span>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="tt-empty">No tickets for this trip yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
