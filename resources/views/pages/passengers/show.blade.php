@extends('layouts.app')

@section('title', 'View Passenger')

@section('content')
    @php
        $v = fn ($x) => ($x === null || $x === '' || $x === '-') ? '—' : $x;
    @endphp

    <x-page-banner title="View Passenger" subtitle="Passenger information and details." />

    <x-card title="Passenger Information" icon="bi-people">
        <div class="pv-fields">
            <div class="tt-field">
                <label>Passenger ID</label>
                <div class="pv-value">{{ $passenger['id'] }}</div>
            </div>
            <div class="tt-field">
                <label>Passenger Name</label>
                <div class="pv-value">{{ $passenger['name'] }}</div>
            </div>
            <div class="tt-field">
                <label>Contact Number</label>
                <div class="pv-value">{{ $v($passenger['contact']) }}</div>
            </div>
            <div class="tt-field">
                <label>Email Address</label>
                <div class="pv-value">{{ $v($passenger['email']) }}</div>
            </div>
            <div class="tt-field">
                <label>Address</label>
                <div class="pv-value">{{ $v($passenger['address'] ?? null) }}</div>
            </div>
            <div class="tt-field">
                <label>Gender</label>
                <div class="pv-value">{{ $v($passenger['gender'] ?? null) }}</div>
            </div>
            <div class="tt-field">
                <label>Date of Birth</label>
                <div class="pv-value">{{ $v($passenger['birthdate'] ?? null) }}</div>
            </div>
            <div class="tt-field">
                <label>Route</label>
                <div class="pv-value">{{ $v($passenger['route']) }}</div>
            </div>
            <div class="tt-field">
                <label>Last Trip</label>
                <div class="pv-value">{{ $v($passenger['last_trip']) }}</div>
            </div>
            <div class="tt-field">
                <label>Status</label>
                <div class="pv-value"><x-status-badge :status="$passenger['status']" /></div>
            </div>
        </div>

        <div class="pv-emergency">
            <div class="pv-emergency__head">
                <i class="bi bi-telephone"></i> Emergency Contact
            </div>
            <div class="pv-fields pv-emergency__body">
                <div class="tt-field">
                    <label>Emergency Contact Name</label>
                    <div class="pv-value">{{ $v($passenger['emergency_name'] ?? null) }}</div>
                </div>
                <div class="tt-field">
                    <label>Emergency Contact Number</label>
                    <div class="pv-value">{{ $v($passenger['emergency_contact'] ?? null) }}</div>
                </div>
            </div>
        </div>

        <div class="pv-actions">
            <a href="{{ route('passengers.index') }}" class="tt-btn pv-back">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </x-card>
@endsection