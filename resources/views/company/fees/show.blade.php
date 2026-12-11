@extends('layouts.company')
@section('title', 'Terminal Fee Details')

@section('content')
@include('company._banner', [
    'title' => 'Terminal Fee Details',
    'sub'   => 'View the details of this fee.',
])

<section class="tt-card co-form-card co-card--spaced">
  <div class="tt-card__head">
    <i class="bi bi-receipt"></i>
    <h3>Fee #{{ $fee->id }}</h3>
    <a href="{{ route('company.fees.index') }}" class="co-backlink"><i class="bi bi-arrow-left"></i> Back to Terminal Fees</a>
  </div>

  <div class="tt-form-grid tt-fee-grid">
    <div class="tt-field">
      <label>Date &amp; Time</label>
      <div class="co-readonly">{{ $fee->fee_date->format('M j, Y · h:i A') }}</div>
    </div>

    <div class="tt-field">
      <label>Fee Type</label>
      <div class="co-readonly">{{ $fee->fee_type }}</div>
    </div>

    <div class="tt-field">
      <label>Route</label>
      <div class="co-readonly">{{ $fee->route ?: '—' }}</div>
    </div>

    <div class="tt-field">
      <label>Vehicle</label>
      <div class="co-readonly">{{ $fee->vehicle?->plate_no ?: ($fee->vehicle?->name ?? '—') }}</div>
    </div>

    <div class="tt-field">
      <label>Amount</label>
      <div class="co-readonly"><strong>₱{{ number_format($fee->amount, 2) }}</strong></div>
    </div>

    <div class="tt-field">
      <label>Status</label>
      <div class="co-readonly">
        <span class="tt-badge {{ $fee->status === 'paid' ? 'tt-badge--ok' : 'tt-badge--warn' }}">{{ ucfirst($fee->status) }}</span>
      </div>
    </div>

    <div class="tt-field span-full">
      <label>Notes</label>
      <div class="co-readonly">{{ $fee->notes ?: '—' }}</div>
    </div>
  </div>

  <div class="tt-form-actions tt-form-actions--start">
    <a href="{{ route('company.fees.index') }}" class="tt-btn tt-btn--soft"><i class="bi bi-arrow-left"></i> Back</a>
  </div>
</section>
@endsection