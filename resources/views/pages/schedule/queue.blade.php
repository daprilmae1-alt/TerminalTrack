@extends('layouts.app')

@section('title', 'Loading Queue')

@section('content')
    <x-page-banner title="Loading Queue" subtitle="Monitor passengers and loading status." image="terminal.jpg" />

    <x-card title="Loading Queue" icon="bi-bus-front">
        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Plate No.</th><th>Route</th><th>Loading Start</th><th>Passengers</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($queue as $row)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $row['plate'] }}</td>
                            <td>{{ $row['route'] }}</td>
                            <td>{{ $row['start'] }}</td>
                            <td>{{ $row['passengers'] }}</td>
                            <td><x-status-badge :status="$row['status']" /></td>
                            <td><x-row-actions /></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="tt-empty">The loading queue is empty.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
