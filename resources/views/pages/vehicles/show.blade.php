@extends('layouts.app')

@section('title', 'Vehicle Details')

@section('content')
    <x-page-banner title="Vehicle Details" subtitle="Vehicle information for {{ $vehicle['plate'] }}." />

    <x-card title="Vehicle Information" icon="bi-bus-front">
        <dl class="vv-details">
            <div>
                <dt>Plate No.</dt>
                <dd>{{ $vehicle['plate'] }}</dd>
            </div>
            <div>
                <dt>Type</dt>
                <dd>{{ $vehicle['type'] }}</dd>
            </div>
            <div>
                <dt>Model</dt>
                <dd>{{ $vehicle['model'] }}</dd>
            </div>
            <div>
                <dt>Capacity</dt>
                <dd>{{ $vehicle['capacity'] }} seats</dd>
            </div>
            <div>
                <dt>Status</dt>
                <dd><x-status-badge :status="$vehicle['status']" /></dd>
            </div>
        </dl>
    </x-card>

    <div class="vv-actions">
        <a href="{{ route('vehicles.index') }}" class="tt-btn vv-back">
            <i class="bi bi-arrow-left"></i> Back to Vehicles
        </a>
    </div>
@endsection