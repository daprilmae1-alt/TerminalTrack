@extends('layouts.company')
@section('title', 'Send Refund')

@section('content')
@php
    $peso = fn ($n) => '₱' . number_format($n, fmod($n, 1) ? 2 : 0);
    $done = $ticket->status === 'refunded';
@endphp

@include('company._banner', [
    'title' => 'Send Refund',
    'sub'   => 'Send the refund to the passenger\'s GCash, then upload your proof of transfer.',
])

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:16px">

  {{-- Passenger's GCash details --}}
  <section class="tt-card" style="padding:20px">
    <h3 style="margin-bottom:12px;color:#0b3f8f">Passenger's GCash</h3>
    <table class="tt-table"><tbody>
      <tr><td>Ticket No.</td><td><strong>{{ $ticket->ticket_no }}</strong></td></tr>
      <tr><td>Passenger</td><td>{{ $ticket->user?->name ?? $ticket->passenger_name }}</td></tr>
      <tr><td>Route</td><td>{{ $ticket->trip?->route ?? $ticket->route }}</td></tr>
      <tr><td>Refund Amount</td><td><strong>{{ $peso($ticket->price) }}</strong></td></tr>
      <tr><td>GCash Name</td><td><strong>{{ $ticket->refund_gcash_name ?: '—' }}</strong></td></tr>
      <tr><td>GCash Number</td><td><strong>{{ $ticket->refund_gcash_number ?: '—' }}</strong></td></tr>
    </tbody></table>

    @if($ticket->refund_gcash_qr)
      <div style="margin-top:14px;text-align:center">
        <div class="co-muted" style="margin-bottom:6px">Passenger's GCash QR</div>
        <img src="{{ asset('storage/' . $ticket->refund_gcash_qr) }}" alt="GCash QR"
             style="max-width:240px;width:100%;border:1px solid #dbeefa;border-radius:12px">
      </div>
    @endif
  </section>

  {{-- Proof form --}}
  <section class="tt-card" style="padding:20px">
    <h3 style="margin-bottom:12px;color:#0b3f8f">Proof of Refund</h3>

    @if($done)
      <p><span class="tt-badge tt-badge--ok">Refunded</span>
         {{ $ticket->refunded_at?->format('M j, Y · h:i A') }}</p>
      <p style="margin-top:10px">Reference No.: <strong>{{ $ticket->refund_reference }}</strong></p>
      @if($ticket->refund_proof)
        <img src="{{ asset('storage/' . $ticket->refund_proof) }}" alt="Proof"
             style="margin-top:10px;max-width:100%;border:1px solid #dbeefa;border-radius:12px">
      @endif
    @else
      <form method="POST" action="{{ route('company.refunds.confirm', $ticket->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        @if($errors->any())
          <div class="co-err" style="margin-bottom:10px">
            @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
          </div>
        @endif

        <label class="tt-label" for="refund_reference">GCash Reference No.</label>
        <input id="refund_reference" name="refund_reference" class="tt-input" value="{{ old('refund_reference') }}"
               placeholder="e.g. 1234567890123" inputmode="numeric" required>

        <label class="tt-label" for="refund_proof" style="margin-top:12px;display:block">Screenshot of transfer (proof)</label>
        <input id="refund_proof" type="file" name="refund_proof" accept="image/*" class="tt-input" required>

        <div style="display:flex;gap:8px;margin-top:16px">
          <button type="submit" class="tt-btn tt-btn--primary"
                  onclick="return confirm('Confirm that you sent {{ $peso($ticket->price) }} to the passenger\'s GCash?')">
            <i class="bi bi-send-check"></i> Submit Refund
          </button>
          <a href="{{ route('company.refunds.index') }}" class="tt-btn">Back</a>
        </div>
      </form>
    @endif
  </section>
</div>
@endsection