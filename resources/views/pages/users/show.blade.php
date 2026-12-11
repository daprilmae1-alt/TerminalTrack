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
@endsection