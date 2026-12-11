@extends('layouts.company')
@section('title', 'My Drivers & Conductors')

@section('content')
@include('company._banner', ['title' => 'My Drivers & Conductors', 'sub' => 'Manage your drivers and conductors.'])

<section class="co-card co-card--spaced">
  <div class="co-card__head">
    <span class="co-card__ico"><i class="bi bi-people"></i></span>
    <h3>Drivers &amp; Conductors</h3>
    <div class="co-tools">
      <a href="{{ route('company.staff.create') }}" class="co-btn"><i class="bi bi-plus-lg"></i> Add Driver / Conductor</a>
    </div>
  </div>

  <div class="co-table-wrap">
    <table class="co-table co-table--light co-table--lg">
      <thead>
        <tr>
          <th>#</th><th>Full Name</th><th>Role</th><th>Contact Number</th>
          <th>License No.</th><th>Status</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($staff as $p)
          <tr>
            <td class="co-num">{{ $staff->firstItem() + $loop->index }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->role }}</td>
            <td>{{ $p->contact }}</td>
            <td>{{ $p->license_no ?: '—' }}</td>
            <td>
              <span class="co-pill co-pill--soft-{{ $p->status === 'active' ? 'green' : 'red' }}">{{ ucfirst($p->status) }}</span>
            </td>
            <td>
              <div class="co-actions">
                <a class="co-btn co-btn--sm" href="{{ route('company.staff.edit', $p->id) }}">
                  <i class="bi bi-pencil-square"></i> Edit
                </a>
                <form method="POST" action="{{ route('company.staff.destroy', $p->id) }}"
                      onsubmit="return confirm('Remove {{ addslashes($p->name) }}?');">
                  @csrf @method('DELETE')
                  <button type="submit" class="co-btn co-btn--sm co-btn--danger"><i class="bi bi-trash"></i> Delete</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="co-empty co-empty--blue">
              No drivers or conductors yet. <a href="{{ route('company.staff.create') }}">Add your first one</a>.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @include('company._pager', ['paginator' => $staff])
</section>
@endsection