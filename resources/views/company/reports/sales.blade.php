@extends('layouts.company')
@section('title', 'Sales Report')

@section('content')
@php
    $qs = array_filter([
        'period' => $period,
        'route'  => $routeId,
        'from'   => $from->toDateString(),
        'to'     => $to->toDateString(),
    ]);
@endphp

@include('company._banner', [
    'title' => 'Sales Report',
    'sub'   => 'Ticket sales per day, week, month or year.',
])

{{-- Quick period buttons (uses the default range of each period) --}}
<div class="co-tabbar" style="margin-bottom:14px">
  <div class="co-tabs">
    @foreach($periods as $key => $label)
      <a class="co-tab {{ $period === $key ? 'is-active' : '' }}"
         href="{{ route('company.reports.sales', array_filter(['period' => $key, 'route' => $routeId])) }}">
        <i class="bi bi-calendar3"></i> {{ $label }} Report
      </a>
    @endforeach
  </div>
</div>

{{-- Filters --}}
<form method="GET" action="{{ route('company.reports.sales') }}" class="tt-card co-rp-filter co-card--spaced">
  <div class="co-rp-filter__row">
    <div class="tt-field">
      <label for="period">Report Period</label>
      <select id="period" name="period" class="tt-select">
        @foreach($periods as $key => $label)
          <option value="{{ $key }}" @selected($period === $key)>{{ $label }} Report</option>
        @endforeach
      </select>
    </div>

    <div class="tt-field">
      <label for="route">Route</label>
      <select id="route" name="route" class="tt-select @error('route') is-invalid @enderror">
        <option value="">All Routes</option>
        @foreach($routes as $r)
          <option value="{{ $r->id }}" @selected((string) $routeId === (string) $r->id)>
            {{ $r->origin }}@if($r->destination ?? null) – {{ $r->destination }}@endif
          </option>
        @endforeach
      </select>
      @error('route')<span class="tt-error">{{ $message }}</span>@enderror
    </div>

    <div class="tt-field">
      <label for="from">From</label>
      <input id="from" name="from" type="date" class="tt-input @error('from') is-invalid @enderror" value="{{ $from->format('Y-m-d') }}">
      @error('from')<span class="tt-error">{{ $message }}</span>@enderror
    </div>

    <div class="tt-field">
      <label for="to">To</label>
      <input id="to" name="to" type="date" class="tt-input @error('to') is-invalid @enderror" value="{{ $to->format('Y-m-d') }}">
      @error('to')<span class="tt-error">{{ $message }}</span>@enderror
    </div>
  </div>

  <button type="submit" class="tt-btn tt-btn--primary"><i class="bi bi-search"></i> Generate</button>
</form>

{{-- Report table --}}
<section class="tt-card co-card--spaced">
  <div class="tt-card__head">
    <i class="bi bi-receipt"></i>
    <h3>{{ $periodLabel }} Sales Report</h3>
    <span class="co-rp-range">{{ $from->format('M j, Y') }} – {{ $to->format('M j, Y') }} · {{ $routeLabel }}</span>
    <div class="co-rp-actions">
      <a class="tt-btn co-rp-outline" href="{{ route('company.reports.sales.print', $qs) }}" target="_blank" rel="noopener">
        <i class="bi bi-printer"></i> Print
      </a>
      <a class="tt-btn tt-btn--primary" href="{{ route('company.reports.sales.export', $qs) }}">
        <i class="bi bi-download"></i> Export
      </a>
    </div>
  </div>

  @include('company.reports._sales')

  <div class="tt-form-actions tt-form-actions--start">
    <a href="{{ route('company.reports.index') }}" class="tt-btn tt-btn--soft"><i class="bi bi-arrow-left"></i> Back to Reports</a>
  </div>
</section>
@endsection