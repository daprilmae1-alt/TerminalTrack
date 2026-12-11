@extends('layouts.user')
@section('title', 'My Profile')

@section('content')
    <x-page-banner title="My Profile" subtitle="Manage your account information and keep your details up to date." />

    <x-card>
        <div class="pp-profile">
            <span class="pp-profile__avatar"><i class="bi bi-person"></i></span>
            <div>
                <h2>{{ $user->name }}</h2>
                <p><i class="bi bi-envelope"></i> {{ $user->email }}</p>
                <p><i class="bi bi-telephone"></i> {{ $user->phone ?: 'No phone number' }}</p>
                <p><i class="bi bi-person"></i> Passenger</p>
            </div>
        </div>
    </x-card>

    <div class="pp-stats" style="grid-template-columns:repeat(3,1fr);margin-top:14px">
        <x-pp.stat label="Total Bookings"   :value="$stats['total']"     icon="bi-ticket-perforated" color="blue" />
        <x-pp.stat label="Completed Trips"  :value="$stats['completed']" icon="bi-check-circle"       color="green" />
        <x-pp.stat label="Pending Bookings" :value="$stats['pending']"   icon="bi-clock"               color="purple" />
    </div>

    <div class="pp-grid pp-grid--even">
        <form method="POST" action="{{ route('user.profile.update') }}">
            @csrf @method('PUT')
            <x-card title="Personal Information" icon="bi-person">
                <div class="tt-form-grid">
                    <div class="tt-field"><label>Full Name</label><input name="name" class="tt-input" value="{{ old('name', $user->name) }}" required></div>
                    <div class="tt-field"><label>Email Address</label><input type="email" name="email" class="tt-input" value="{{ old('email', $user->email) }}" required></div>
                    <div class="tt-field"><label>Phone Number</label><input name="phone" class="tt-input" value="{{ old('phone', $user->phone) }}"></div>
                    <div class="tt-field"><label>Gender</label>
                        <select name="gender" class="tt-select">
                            <option value="">—</option>
                            @foreach (['Male', 'Female', 'Other'] as $g)<option @selected(old('gender', $user->gender) === $g)>{{ $g }}</option>@endforeach
                        </select>
                    </div>
                    <div class="tt-field"><label>Date of Birth</label><input type="date" name="birth_date" class="tt-input" value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}"></div>
                </div>
                <div class="tt-form-actions tt-form-actions--end"><button class="tt-btn tt-btn--primary" type="submit">Save Changes</button></div>
            </x-card>
        </form>

        <x-card title="Account Settings" icon="bi-gear">
            <a class="pp-set" href="{{ route('user.settings') }}#password"><span>Change Password</span><i class="bi bi-chevron-right"></i></a>
            <a class="pp-set" href="{{ route('user.settings') }}"><span>Notification Preferences</span><i class="bi bi-chevron-right"></i></a>
        </x-card>
    </div>

    <x-card title="Recent Activity" icon="bi-clock-history">
        <ul class="pp-list">
            @forelse ($activity as $a)
                <li><div>Booked a trip <small>{{ $a->route }} · {{ $a->issued_at->format('M j, Y h:i A') }}</small></div><x-status-badge :status="ucfirst($a->status)" /></li>
            @empty
                <li>No activity yet.</li>
            @endforelse
        </ul>
    </x-card>
@endsection
