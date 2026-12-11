@extends('layouts.company')
@section('title', 'Lost & Found')

@section('content')
@php
    $tabs = [
        'all'     => ['All',     'bi-list-ul'],
        'pending' => ['Pending', 'bi-hourglass-split'],
        'found'   => ['Found',   'bi-search'],
        'claimed' => ['Claimed', 'bi-check2-circle'],
    ];
@endphp

@include('company._banner', [
    'title' => 'Lost & Found',
    'sub'   => 'Items reported by your passengers. Pending = reported lost, Found = located at the terminal, Claimed = returned to the owner.',
])

<section class="tt-card co-fees">
  <div class="co-tabbar">
    <div class="co-tabs">
      @foreach($tabs as $key => [$label, $icon])
        <a class="co-tab {{ $filter === $key ? 'is-active' : '' }}" href="{{ route('company.lost-found.index', ['status' => $key]) }}">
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
          <th>Reference No.</th>
          <th>Item</th>
          <th>Category</th>
          <th>Location</th>
          <th>Passenger</th>
          <th>Date</th>
          <th>Status</th>
          <th>Update</th>
        </tr>
      </thead>
      <tbody>
        @forelse($list as $i)
          @php
              $st   = strtolower($i->status);
              $date = $i->found_on ? \Carbon\Carbon::parse($i->found_on) : $i->created_at;
          @endphp
          <tr>
            <td><strong>{{ $loop->iteration }}</strong></td>
            <td>{{ $i->reference_no }}</td>
            <td>{{ $i->item }}</td>
            <td>{{ $i->category ?: '—' }}</td>
            <td>{{ $i->location ?: '—' }}</td>
            <td>{{ $i->passenger_name ?: '—' }}</td>
            <td>{{ $date?->format('M j, Y') }}</td>
            <td>
              <span class="tt-badge {{ $st === 'pending' ? 'tt-badge--warn' : 'tt-badge--ok' }}">{{ ucfirst($st) }}</span>
            </td>
            <td>
              <form method="POST" action="{{ route('company.lost-found.status', $i->id) }}"
                    style="margin:0;display:flex;gap:6px;align-items:center">
                @csrf
                @method('PATCH')
                <select name="status" style="height:32px;border:1px solid #dbeefa;background:#f1f9fe;border-radius:8px;padding:0 8px">
                  @foreach($statuses as $s)
                    <option value="{{ $s }}" @selected($st === $s)>{{ ucfirst($s) }}</option>
                  @endforeach
                </select>
                <button type="submit" class="tt-btn tt-btn--primary" style="height:32px;padding:0 12px">Save</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="9" class="tt-empty">No lost &amp; found reports from your passengers yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection