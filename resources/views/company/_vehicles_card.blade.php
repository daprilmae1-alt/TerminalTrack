<div class="tt-card">
  <div class="tt-card__head">
    <i class="bi bi-bus-front"></i>
    <h3>My vehicles</h3>
    <a href="{{ route('company.vehicles.create') }}" class="co-link" style="margin-left:auto">+ Register vehicle</a>
  </div>

  <div class="tt-table-wrap">
    <table class="tt-table">
      <thead>
        <tr><th>Name</th><th>Plate</th><th>Type</th><th>Seats</th><th>Status</th></tr>
      </thead>
      <tbody>
        @forelse($vehicles->take(5) as $v)
          <tr>
            <td>{{ $v->name }}</td>
            <td>{{ $v->plate_no ?: '—' }}</td>
            <td>{{ $v->type }}</td>
            <td>{{ $v->seats }}</td>
            <td>@include('company._badge', ['s' => $v->status ?? 'active'])</td>
          </tr>
        @empty
          <tr><td colspan="5" class="tt-empty">No vehicles yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if($vehicles->count() > 5)
    <a href="{{ route('company.vehicles.index') }}" class="co-link">View all {{ $vehicles->count() }} vehicles →</a>
  @endif
</div>