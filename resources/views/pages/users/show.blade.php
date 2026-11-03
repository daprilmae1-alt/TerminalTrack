@extends('layouts.app')

@section('title', 'View User')

@section('content')
    {{-- BREADCRUMB --}}
    <nav class="vu-crumbs">
        <i class="bi bi-house-door"></i>
        <span>›</span>
        <a href="{{ route('users.index') }}">User Management</a>
        <span>/</span>
        <strong>View User</strong>
    </nav>

    <x-page-banner title="View User" subtitle="View user details and account information." />

    @if (session('success'))
        <div class="vu-success">{{ session('success') }}</div>
    @endif

    <x-card title="User Details" icon="bi-person-circle">
        <div class="vu-top">
            <div class="vu-avatar">
                <div class="vu-avatar__circle"><i class="bi bi-person-fill"></i></div>
                <x-status-badge :status="$user['status']" />
            </div>

            <div class="vu-rows">
                <div class="vu-row"><span>Full Name:</span><strong>{{ $user['name'] }}</strong></div>
                <div class="vu-row"><span>Email:</span><strong>{{ $user['email'] }}</strong></div>
                <div class="vu-row"><span>Position:</span><strong>{{ $user['position'] }}</strong></div>
                <div class="vu-row"><span>Status:</span><strong><x-status-badge :status="$user['status']" /></strong></div>
                <div class="vu-row"><span>Created At:</span><strong>{{ $user['created_at'] }}</strong></div>
                <div class="vu-row"><span>Updated At:</span><strong>{{ $user['updated_at'] }}</strong></div>
            </div>
        </div>

        <div class="vu-account">
            <h4><i class="bi bi-lock-fill"></i> Account Information</h4>
            <div class="vu-row"><span>Username:</span><strong>{{ $user['username'] }}</strong></div>
            <div class="vu-row"><span>Role:</span><strong>{{ $user['position'] }}</strong></div>
        </div>
    </x-card>

    <div class="vu-actions">
        <a href="{{ route('users.index') }}" class="tt-btn vu-back">
            <i class="bi bi-arrow-left"></i> Back to Users
        </a>
        <a href="{{ route('users.edit', $user['id']) }}" class="tt-btn tt-btn--primary">
            <i class="bi bi-pencil"></i> Edit User
        </a>
    </div>

    <style>
        .vu-crumbs { display: flex; gap: .5rem; align-items: center; margin: 0 0 1rem; font-size: 1.05rem; }
        .vu-crumbs i { color: #0a5bd3; }
        .vu-crumbs a { color: #0a5bd3; text-decoration: none; }
        .vu-crumbs span { color: #8a97a8; }
        .vu-crumbs strong { color: #0a3d8f; }

        .vu-top { display: grid; grid-template-columns: 260px 1fr; gap: 1.5rem; align-items: center; }
        .vu-avatar { display: flex; flex-direction: column; align-items: center; gap: 1rem; }
        .vu-avatar__circle { width: 180px; height: 180px; border-radius: 50%; background: #64a9ff; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 6.5rem; overflow: hidden; }

        .vu-rows, .vu-account { display: flex; flex-direction: column; gap: .5rem; }
        .vu-row { display: grid; grid-template-columns: 1fr 2fr; gap: .5rem; }
        .vu-row span, .vu-row strong { padding: .65rem 1rem; border-radius: 6px; }
        .vu-row span { background: #e8f0fb; color: #0a3d8f; font-weight: 700; }
        .vu-row strong { background: #f3f7fd; color: #0a3d8f; font-weight: 600; }

        .vu-account { margin-top: 1.5rem; padding: 1rem; border: 1px solid #d3e0f2; border-radius: 10px; }
        .vu-account h4 { margin: 0 0 .5rem; color: #0a5bd3; font-size: 1.15rem; font-weight: 700; display: flex; align-items: center; gap: .5rem; }

        .vu-actions { display: flex; justify-content: flex-end; gap: .75rem; margin-top: 1.25rem; }
        .vu-back { background: #fff; color: #0a5bd3; border: 1.5px solid #0a5bd3; text-decoration: none; display: inline-flex; align-items: center; gap: .4rem; }
        .vu-back:hover { background: #eef4fd; color: #0a5bd3; }

        .vu-success { margin-bottom: 1rem; padding: .8rem 1rem; background: #d7f5e3; border: 1px solid #a8e3c2; border-radius: 8px; color: #1a7f4b; }

        @media (max-width: 900px) {
            .vu-top { grid-template-columns: 1fr; }
            .vu-row { grid-template-columns: 1fr; }
        }
    </style>
@endsection