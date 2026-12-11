@extends('layouts.app')

@section('title', 'View Terminal')

@section('content')
    {{-- BREADCRUMB --}}
    <nav class="ee-crumbs">
        <a href="#">Routes</a>
        <span>/</span>
        <a href="{{ route('routes.stops') }}">Stops / Terminals</a>
        <span>/</span>
        <strong>View Terminal</strong>
    </nav>

    <x-page-banner title="View Terminal" subtitle="Terminal information." />

    <x-card title="Terminal Information" icon="bi-geo-alt">
        <div class="ee-grid">

            <div class="tt-field">
                <label>Terminal Name</label>
                <div class="vt-value">{{ $terminal['name'] }}</div>
            </div>

            <div class="tt-field">
                <label>Location</label>
                <div class="vt-value">{{ $terminal['location'] }}</div>
            </div>

            <div class="tt-field">
                <label>Capacity</label>
                <div class="vt-value">{{ $terminal['capacity'] }} buses</div>
            </div>

            <div class="tt-field">
                <label>Status</label>
                <div class="vt-value"><x-status-badge :status="$terminal['status']" /></div>
            </div>

            <div class="tt-field ee-span2">
                <label>Address</label>
                <div class="vt-value">{{ $terminal['address'] }}</div>
            </div>

            <div class="tt-field ee-span2">
                <label>Contact Number</label>
                <div class="vt-value">{{ $terminal['contact'] }}</div>
            </div>

            <div class="tt-field ee-span2">
                <label>Description</label>
                <div class="vt-value">{{ $terminal['description'] ?: '—' }}</div>
            </div>
        </div>

        <div class="ee-actions">
            <span></span>
            <div class="ee-buttons">
                <a href="{{ route('routes.stops') }}" class="tt-btn ee-cancel">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </x-card>
@endsection