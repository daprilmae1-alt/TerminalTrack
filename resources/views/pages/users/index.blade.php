@extends('layouts.app')

@section('title', 'User Management')

@section('content')
    <x-page-banner title="User Management" subtitle="View and manage user accounts and application access." image="bus-lake.jpg" />

    <x-user-tabs />

    <x-card title="Users List" icon="bi-people">
        <x-slot:actions>
            <form method="GET" action="{{ url()->current() }}" class="tt-card__tools">
                <div class="tt-input-icon">
                    <i class="bi bi-search"></i>
                    <input type="text" name="q" class="tt-input" placeholder="Search here..." value="{{ request('q') }}">
                </div>
                <a href="{{ route('users.create') }}" class="tt-btn tt-btn--primary">
                    <i class="bi bi-plus-lg"></i> Add User
                </a>
            </form>
        </x-slot:actions>

        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Full Name</th><th>Email</th><th>Position</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $user['name'] }}</td>
                            <td>{{ $user['email'] }}</td>
                            <td>{{ $user['position'] }}</td>
                            <td><x-status-badge :status="$user['status']" /></td>
                            <td>
                                <x-row-actions
                                    :view="route('users.show', $user['id'] ?? $loop->iteration)"
                                    :edit="route('users.edit', $user['id'] ?? $loop->iteration)" />
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="tt-empty">No users found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </x-card>
@endsection