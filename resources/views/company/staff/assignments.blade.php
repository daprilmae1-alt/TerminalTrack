@extends('layouts.company')
@section('title', 'My Assignments')

@section('content')
@include('company._banner', ['title' => 'My Assignments', 'sub' => 'View and manage your vehicle assignments.'])

<section class="co-card co-card--spaced">
  <div class="co-card__head">
    <span class="co-card__ico"><i class="bi bi-clipboard-check"></i></span>
    <h3>My Assignments</h3>
    <div class="co-tools">
      <a href="{{ route('company.staff.assignments.create') }}" class="co-btn"><i class="bi bi-plus-lg"></i> Add Assignment</a>
    </div>
  </div>

  <div class="co-table-wrap">
    <table class="co-table co-table--light co-table--lg">
      <thead>
        <tr>
          <th>#</th><th>Driver/Conductor</th><th>Vehicle</th><th>Route</th>
          <th>Shift</th><th>Date Assigned</th><th>Status</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($assignments as $a)
          <tr>
            <td class="co-num">{{ $assignments->firstItem() + $loop->index }}</td>
            <td>{{ $a->staff->name ?? '—' }}</td>
            <td>{{ $a->vehicle->name ?? '—' }}</td>
            <td>{{ $a->route->name ?? '—' }}</td>
            <td>{{ $a->shift ?: '—' }}</td>
            <td>{{ $a->assigned_date ? \Carbon\Carbon::parse($a->assigned_date)->format('M. j, Y') : '—' }}</td>
            <td>
              <span class="co-pill co-pill--soft-{{ $a->status === 'active' ? 'green' : 'red' }}">{{ ucfirst($a->status) }}</span>
            </td>
            <td>
              <div style="display:flex;gap:6px;align-items:center">
                <a class="co-btn co-btn--sm" href="{{ route('company.staff.assignments.show', $a->id) }}">
                  <i class="bi bi-eye"></i> View
                </a>
                <form method="POST" action="{{ route('company.staff.assignment.destroy', $a->id) }}" style="margin:0"
                      onsubmit="return confirm('Remove this assignment?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="co-btn co-btn--sm" style="background:#ef4444;color:#fff;border:0">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="co-empty co-empty--blue">
              No assignments yet. <a href="{{ route('company.staff.assignments.create') }}">Add your first assignment</a>.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @include('company._pager', ['paginator' => $assignments])
</section>
@endsection