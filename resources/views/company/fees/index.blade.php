@extends('layouts.company')
@section('title', 'Terminal Fees')

@section('content')
@php
    $peso = fn ($n) => '₱' . number_format($n, fmod($n, 1) ? 2 : 0);
@endphp

@include('company._banner', [
    'title' => 'Terminal Fees',
    'sub'   => 'Track and manage the terminal fees charged to your vehicles.',
])

{{-- KPI cards --}}
<div class="co-kpis">
  <div class="co-kpi">
    <span class="co-kpi__ico"><i class="bi bi-receipt"></i></span>
    <div class="co-kpi__label">Total Fees Today</div>
    <div class="co-kpi__value">{{ $peso($stats['total']) }}</div>
    @if($stats['change'] === null)
      <div class="co-kpi__sub">No fees yesterday</div>
    @elseif($stats['change'] < 0)
      <div class="co-kpi__sub co-kpi__sub--down"><i class="bi bi-arrow-down"></i> {{ abs($stats['change']) }}% vs. yesterday</div>
    @else
      <div class="co-kpi__sub co-kpi__sub--up"><i class="bi bi-arrow-up"></i> {{ $stats['change'] }}% vs. yesterday</div>
    @endif
  </div>

  <div class="co-kpi">
    <span class="co-kpi__ico"><i class="bi bi-check-circle"></i></span>
    <div class="co-kpi__label">Paid</div>
    <div class="co-kpi__value">{{ $peso($stats['paid']) }}</div>
    <div class="co-kpi__sub">{{ $stats['paid_count'] }} {{ \Illuminate\Support\Str::plural('fee', $stats['paid_count']) }}</div>
  </div>

  <div class="co-kpi">
    <span class="co-kpi__ico"><i class="bi bi-clock"></i></span>
    <div class="co-kpi__label">Pending</div>
    <div class="co-kpi__value">{{ $peso($stats['pending']) }}</div>
    <div class="co-kpi__sub">{{ $stats['pending_count'] }} {{ \Illuminate\Support\Str::plural('fee', $stats['pending_count']) }}</div>
  </div>
</div>

{{-- Tabs + table --}}
<section class="tt-card co-fees">
  <div class="co-tabbar">
    <div class="co-tabs">
      <a class="co-tab is-active" href="{{ route('company.fees.index') }}"><i class="bi bi-receipt"></i> Terminal Fees</a>
    </div>
    <a href="{{ route('company.fees.create') }}" class="tt-btn tt-btn--primary co-addbtn">
      <i class="bi bi-plus-lg"></i> Add Terminal Fee
    </a>
  </div>

  <div class="tt-table-wrap">
    <table class="tt-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Date &amp; Time</th>
          <th>Fee Type</th>
          <th>Vehicle</th>
          <th>Route</th>
          <th>Amount</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($fees as $fee)
          <tr>
            <td><strong>{{ $loop->iteration }}</strong></td>
            <td>{{ $fee->fee_date->format('M j, Y · h:i A') }}</td>
            <td>{{ $fee->fee_type }}</td>
            <td>{{ $fee->vehicle?->plate_no ?: ($fee->vehicle?->name ?? '—') }}</td>
            <td>{{ $fee->route ?: '—' }}</td>
            <td><strong>{{ $peso($fee->amount) }}</strong></td>
            <td>
              <span class="tt-badge {{ $fee->status === 'paid' ? 'tt-badge--ok' : 'tt-badge--warn' }}">
                {{ ucfirst($fee->status) }}
              </span>
            </td>
            <td>
              <a class="tt-icon-btn" href="{{ route('company.fees.show', $fee->id) }}">
                <i class="bi bi-eye"></i> View
              </a>
            </td>
          </tr>
        @empty
          <tr><td colspan="8" class="tt-empty">No terminal fees yet. <a href="{{ route('company.fees.create') }}">Add your first fee</a>.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection