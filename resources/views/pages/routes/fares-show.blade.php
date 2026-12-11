@extends('layouts.app')

@section('title', 'View Fare')

@section('content')
    {{-- BREADCRUMB --}}
    <nav class="ef-crumbs">
        <a href="#">Routes</a>
        <span>/</span>
        <a href="{{ route('routes.fares') }}">Fare Management</a>
        <span>/</span>
        <strong>View Fare</strong>
    </nav>

    <x-page-banner title="View Fare" subtitle="Fare information for this route and vehicle type." />

    <x-card title="Fare Information" icon="bi-currency-dollar">
        <div class="ef-grid">

            <div class="tt-field">
                <label>Route</label>
                <div class="vf-value">{{ $fare['route'] }}</div>
            </div>

            <div class="tt-field">
                <label>Vehicle Type</label>
                <div class="vf-value">{{ $fare['vehicle_type'] }}</div>
            </div>

            <div class="tt-field">
                <label>Base Fare</label>
                <div class="vf-value">₱{{ number_format($fare['base_fare'], 2) }}</div>
            </div>

            <div class="tt-field">
                <label>Status</label>
                <div class="vf-value"><x-status-badge :status="$fare['status']" /></div>
            </div>

            <div class="tt-field ef-span2">
                <label>Additional Fare</label>
                <div class="vf-value">₱{{ number_format($fare['additional_fare'], 2) }}</div>
            </div>

            <div class="tt-field ef-span2">
                <label>Notes</label>
                <div class="vf-value">{{ $fare['notes'] ?: '—' }}</div>
            </div>
        </div>

        <div class="ef-actions">
            <span></span>
            <div class="ef-buttons">
                <a href="{{ route('routes.fares') }}" class="tt-btn ef-cancel">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </x-card>
@endsection