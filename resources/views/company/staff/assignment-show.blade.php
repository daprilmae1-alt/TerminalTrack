@extends('layouts.company')
@section('title', 'Assignment Details')

@section('content')
@include('company._banner', ['title' => 'Assignment Details', 'sub' => 'View this vehicle assignment.'])

<section class="co-card co-card--spaced co-form-card">
  <div class="co-card__head">
    <span class="co-card__ico"><i class="bi bi-clipboard-check"></i></span>
    <h3>Assignment Details</h3>
  </div>

  <div class="co-form-grid">
    <div class="co-filter__field"><label>Driver/Conductor</label>
      <div class="co-readonly">{{ $assignment->staff->name ?? '—' }} ({{ $assignment->staff->role ?? '—' }})</div></div>
    <div class="co-filter__field"><label>Vehicle</label>
      <div class="co-readonly">{{ $assignment->vehicle->name ?? '—' }}</div></div>
    <div class="co-filter__field"><label>Route</label>
      <div class="co-readonly">{{ $assignment->route->name ?? '—' }}</div></div>
    <div class="co-filter__field"><label>Shift</label>
      <div class="co-readonly">{{ $assignment->shift ?: '—' }}</div></div>
    <div class="co-filter__field"><label>Date Assigned</label>
      <div class="co-readonly">{{ $assignment->assigned_date ? \Carbon\Carbon::parse($assignment->assigned_date)->format('M. j, Y') : '—' }}</div></div>
    <div class="co-filter__field"><label>Status</label>
      <div class="co-readonly">{{ ucfirst($assignment->status) }}</div></div>
  </div>

  <div class="co-form-actions">
    <form method="POST" action="{{ route('company.staff.assignment.toggle', $assignment->id) }}">
      @csrf @method('PATCH')
      <button type="submit" class="co-btn">
        <i class="bi bi-arrow-repeat"></i> {{ $assignment->status === 'active' ? 'Deactivate' : 'Activate' }}
      </button>
    </form>

    <form method="POST" action="{{ route('company.staff.assignment.destroy', $assignment->id) }}"
          onsubmit="return confirm('Remove this assignment?');">
      @csrf @method('DELETE')
      <button type="submit" class="co-btn co-btn--danger"><i class="bi bi-trash"></i> Remove</button>
    </form>

    <a href="{{ route('company.staff.assignments') }}" class="co-btn co-btn--ghost">Back</a>
  </div>
</section>
@endsection