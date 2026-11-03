@extends('layouts.app')

@section('title', 'Departure Status')

@section('content')
    <x-page-banner title="Departure Status" subtitle="Monitor departure times and trip status." image="terminal.jpg" />

    <x-card title="Departure Status" icon="bi-bus-front">
        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Plate No.</th><th>Route</th><th>Scheduled Departure</th><th>Actual Departure</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse ($departures as $row)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $row['plate'] }}</td>
                            <td>{{ $row['route'] }}</td>
                            <td>{{ $row['scheduled'] }}</td>
                            <td>{{ $row['actual'] }}</td>
                            <td><x-status-badge :status="$row['status']" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="tt-empty">No departures recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
