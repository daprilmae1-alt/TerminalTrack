@extends('layouts.user')
@section('title', 'Routes')

@section('content')
    <x-page-banner title="Routes" subtitle="Check available routes, fares and schedules." />

    <div class="pp-stats">
        <x-pp.stat label="Total Routes"    :value="$stats['total']"    icon="bi-signpost-split" color="purple" />
        <x-pp.stat label="Active Routes"   :value="$stats['active']"   icon="bi-geo-alt"        color="green" />
        <x-pp.stat label="Scheduled Trips" :value="$stats['trips']"    icon="bi-bus-front"      color="blue" />
        <x-pp.stat label="Inactive Routes" :value="$stats['inactive']" icon="bi-exclamation-triangle" color="red" />
    </div>

    <div class="pp-grid">
        <x-card title="All Routes" icon="bi-geo-alt">
            <div class="tt-table-wrap"><table class="tt-table">
                <thead><tr><th>Route</th><th>Trips</th><th>Avg. Fare</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @forelse ($routes as $r)
                    <tr>
                        <td>{{ $r['name'] }}</td>
                        <td>{{ $r['trips'] }}</td>
                        <td>{{ $r['fare'] !== null ? '₱' . number_format($r['fare'], 2) : '—' }}</td>
                        <td><x-status-badge :status="$r['status']" /></td>
                        <td>
                            @if($r['trips'] > 0)
                                <a href="{{ route('user.bookings.create') }}">Book →</a>
                            @else
                                <span class="co-muted">No trips yet</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="tt-empty">No routes available yet.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </x-card>

        <x-card title="Routes Overview" icon="bi-bar-chart">
            @php $top = $routes->take(5); $max = max(1, $top->max('trips')); @endphp
            <div class="pp-bars">
                @foreach ($top as $r)
                    <div>{{ $r['trips'] }}<span style="height:{{ $r['trips'] / $max * 100 }}%"></span></div>
                @endforeach
            </div>
            <div class="pp-bars-labels">@foreach ($top as $r)<div>{{ $r['name'] }}</div>@endforeach</div>
        </x-card>
    </div>
@endsection
