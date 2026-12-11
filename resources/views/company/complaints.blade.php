@extends('layouts.company')
@section('title', 'Complaints')

@section('content')
@php
    $tabs = [
        'all'      => ['All',      'bi-list-ul'],
        'open'     => ['Open',     'bi-exclamation-circle'],
        'pending'  => ['Pending',  'bi-hourglass-split'],
        'resolved' => ['Resolved', 'bi-check2-circle'],
    ];
@endphp

@include('company._banner', [
    'title' => 'Complaints',
    'sub'   => 'Complaints filed by passengers.',
])

<section class="tt-card co-fees">
  <div class="co-tabbar">
    <div class="co-tabs">
      @foreach($tabs as $key => [$label, $icon])
        <a class="co-tab {{ $filter === $key ? 'is-active' : '' }}" href="{{ route('company.complaints.index', ['status' => $key]) }}">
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
          <th>Complaint No.</th>
          <th>Passenger</th>
          <th>Subject</th>
          <th>Category</th>
          <th>Date Filed</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse($list as $c)
          @php $st = strtolower($c->status); @endphp
          <tr>
            <td><strong>{{ $loop->iteration }}</strong></td>
            <td>{{ $c->complaint_no }}</td>
            <td>{{ $c->passenger_name ?: '—' }}</td>
            <td>
              {{ $c->subject }}
              @if($c->description)
                <br><small class="co-muted">{{ \Illuminate\Support\Str::limit($c->description, 80) }}</small>
              @endif
            </td>
            <td>{{ $c->category ?: '—' }}</td>
            <td>{{ $c->created_at?->format('M j, Y') }}</td>
            <td>
              <span class="tt-badge {{ $st === 'resolved' ? 'tt-badge--ok' : 'tt-badge--warn' }}">{{ ucfirst($st) }}</span>
            </td>
            <td>
              @if($st === 'resolved')
                <span class="co-muted">Done</span>
              @else
                <form method="POST" action="{{ route('company.complaints.resolve', $c->id) }}" style="margin:0"
                      onsubmit="return confirm('Mark this complaint as resolved?')">
                  @csrf
                  @method('PATCH')
                  <button type="submit" title="Resolve" aria-label="Resolve"
                          style="width:34px; height:34px; display:inline-flex; align-items:center; justify-content:center;
                                background:#fff; color:#15803d; border:1.5px solid #15803d; border-radius:8px; cursor:pointer;">
                      <i class="bi bi-check-lg"></i>
                  </button>
                </form>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="8" class="tt-empty">No complaints from your passengers yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection