@extends('layouts.app')

@section('title', 'View Trip')

@section('content')
    <x-page-banner title="View Trip" subtitle="Scheduled trip information." />

    {{-- BREADCRUMB --}}
    <nav class="et-crumbs">
        <a href="#">Schedule</a>
        <span>/</span>
        <a href="{{ route('schedule.trips') }}">Trip Schedule</a>
        <span>/</span>
        <strong>View Trip</strong>
    </nav>

    <x-card title="Trip Information" icon="bi-calendar3">
        <div class="et-grid">

            {{-- Departure Time --}}
            <div class="tt-field">
                <label>Departure Time</label>
                <div class="et-input">
                    <i class="bi bi-clock"></i>
                    <div class="et-value">{{ $trip['time'] ?? '—' }}</div>
                </div>
            </div>

            {{-- Vehicle Type --}}
            <div class="tt-field">
                <label>Vehicle Type</label>
                <div class="et-input">
                    <i class="bi bi-bus-front"></i>
                    <div class="et-value">{{ $trip['type'] ?? '—' }}</div>
                </div>
            </div>

            {{-- Route --}}
            <div class="tt-field">
                <label>Route</label>
                <div class="et-input">
                    <i class="bi bi-geo-alt"></i>
                    <div class="et-value">{{ $trip['route'] ?? '—' }}</div>
                </div>
            </div>

            {{-- Trip Date --}}
            <div class="tt-field">
                <label>Trip Date</label>
                <div class="et-input">
                    <i class="bi bi-calendar-event"></i>
                    <div class="et-value">{{ $trip['trip_date'] ?? '—' }}</div>
                </div>
            </div>

            {{-- Vehicle --}}
            <div class="tt-field">
                <label>Vehicle</label>
                <div class="et-input">
                    <i class="bi bi-bus-front"></i>
                    <div class="et-value">{{ $trip['vehicle'] ?? '—' }}</div>
                </div>
            </div>

            {{-- Status --}}
            <div class="tt-field">
                <label>Status</label>
                <div class="et-input">
                    <i class="bi bi-activity"></i>
                    <div class="et-value"><x-status-badge :status="$trip['status'] ?? ''" /></div>
                </div>
            </div>

            {{-- Driver --}}
            <div class="tt-field">
                <label>Driver</label>
                <div class="et-input">
                    <i class="bi bi-person"></i>
                    <div class="et-value">{{ $trip['driver'] ?? '—' }}</div>
                </div>
            </div>

            <div></div>

            {{-- Remarks --}}
            <div class="tt-field et-span2">
                <label>Remarks</label>
                <div class="et-input et-input--area">
                    <i class="bi bi-chat-square-text"></i>
                    <div class="et-value et-value--area">{{ ($trip['remarks'] ?? null) ?: 'No remarks.' }}</div>
                </div>
            </div>
        </div>

        <div class="et-actions">
            <a href="{{ route('schedule.trips') }}" class="tt-btn et-cancel">
                <i class="bi bi-arrow-left"></i> Back to Schedule
            </a>
        </div>
    </x-card>
@endsection