@extends('layouts.app')

@section('title', 'Standby Units')

@section('content')
    <x-page-banner title="Standby Units" subtitle="View and manage available standby units." image="terminal.jpg" />

    <x-card title="Standby Units" icon="bi-bus-front">
        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Plate No.</th><th>Type</th><th>Capacity</th><th>Location</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse ($units as $unit)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $unit['plate'] }}</td>
                            <td>{{ $unit['type'] }}</td>
                            <td>{{ $unit['capacity'] }}</td>
                            <td>{{ $unit['location'] }}</td>
                            <td><x-status-badge :status="$unit['status']" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="tt-empty">No standby units available.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
