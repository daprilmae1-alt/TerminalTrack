@extends('layouts.app')

@section('title', 'View Route')

@section('content')
    <x-page-banner title="View Route" subtitle="Route details and information." />

    {{-- BREADCRUMB --}}
    <nav class="er-crumbs">
        <a href="#">Routes</a>
        <span>/</span>
        <a href="{{ route('routes.index') }}">Route Management</a>
        <span>/</span>
        <strong>View Route</strong>
    </nav>

    <x-card title="Route Information" icon="bi-sign-turn-right">
        <div class="er-grid">

            {{-- Route Name --}}
            <div class="tt-field">
                <label>Route Name</label>
                <div class="er-input">
                    <i class="bi bi-sign-turn-right"></i>
                    <div class="er-value">{{ $routeData['name'] ?? '—' }}</div>
                </div>
            </div>

            {{-- Origin --}}
            <div class="tt-field">
                <label>Origin</label>
                <div class="er-input">
                    <i class="bi bi-geo-alt-fill"></i>
                    <div class="er-value">{{ $routeData['origin'] ?? '—' }}</div>
                </div>
            </div>

            {{-- Destination --}}
            <div class="tt-field">
                <label>Destination</label>
                <div class="er-input">
                    <i class="bi bi-geo-alt-fill"></i>
                    <div class="er-value">{{ $routeData['destination'] ?? '—' }}</div>
                </div>
            </div>

            {{-- Distance --}}
            <div class="tt-field">
                <label>Distance</label>
                <div class="er-input">
                    <i class="bi bi-signpost-2-fill"></i>
                    <div class="er-value">{{ isset($routeData['distance']) ? $routeData['distance'] . ' km' : '—' }}</div>
                </div>
            </div>

            {{-- Status --}}
            <div class="tt-field">
                <label>Status</label>
                <div class="er-input">
                    <i class="bi bi-circle-fill er-dot {{ ($routeData['status'] ?? '') === 'Active' ? '' : 'is-inactive' }}"></i>
                    <div class="er-value"><x-status-badge :status="$routeData['status'] ?? ''" /></div>
                </div>
            </div>

            <div></div>

            {{-- Remarks --}}
            <div class="tt-field er-span2">
                <label>Remarks</label>
                <div class="er-input er-input--area">
                    <i class="bi bi-chat-square-text"></i>
                    <div class="er-value er-value--area">{{ ($routeData['remarks'] ?? null) ?: 'No remarks.' }}</div>
                </div>
            </div>
        </div>

        <div class="er-actions">
            <a href="{{ route('routes.index') }}" class="tt-btn er-cancel">
                <i class="bi bi-arrow-left"></i> Back to Routes
            </a>
        </div>
    </x-card>
@endsection