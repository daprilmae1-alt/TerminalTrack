@extends('layouts.app')

@section('title', 'Driver & Conductor Assignment')

@section('content')
    <x-page-banner title="Driver & Conductor Assignment" subtitle="Assign and monitor personnel for each trip." image="driver.jpg" />

    <x-card title="Assignments" icon="bi-people">
        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Plate No.</th><th>Route</th><th>Driver</th><th>Conductor</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse ($assignments as $row)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $row['plate'] }}</td>
                            <td>{{ $row['route'] }}</td>
                            <td>{{ $row['driver'] }}</td>
                            <td>{{ $row['conductor'] }}</td>
                            <td><x-status-badge :status="$row['status']" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="tt-empty">No assignments yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
