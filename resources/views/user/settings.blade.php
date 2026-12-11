@extends('layouts.user')
@section('title', 'Settings')

@section('content')
    <x-page-banner title="Settings" subtitle="Manage your account settings and preferences." />

    <div class="pp-grid pp-grid--even">
        <x-card title="Account Settings" icon="bi-gear">
            <a class="pp-set" href="{{ route('user.profile') }}"><span>Personal Information<small>Update your name, email, and contact details</small></span><i class="bi bi-chevron-right"></i></a>
            <a class="pp-set" href="#password"><span>Change Password<small>Keep your account secure</small></span><i class="bi bi-chevron-right"></i></a>
        </x-card>

        <x-card title="Notification Settings" icon="bi-bell">
            {{-- UI only for now: wire these to a user_preferences table when you need them saved --}}
            @foreach (['Booking Updates' => 'Get notified about your trips', 'Announcements' => 'Receive system announcements', 'Promotions' => 'Get the latest offers and news'] as $t => $d)
                <label class="pp-set"><span>{{ $t }}<small>{{ $d }}</small></span><input type="checkbox" {{ $t !== 'Promotions' ? 'checked' : '' }}></label>
            @endforeach
        </x-card>
    </div>

    <form method="POST" action="{{ route('user.settings.password') }}" id="password">
        @csrf @method('PUT')
        <x-card title="Change Password" icon="bi-shield-lock">
            <div class="tt-form-grid tt-form-grid--2">
                <div class="tt-field" style="grid-column:1/-1"><label>Current Password</label><input type="password" name="current_password" class="tt-input" required></div>
                <div class="tt-field"><label>New Password</label><input type="password" name="password" class="tt-input" required></div>
                <div class="tt-field"><label>Confirm New Password</label><input type="password" name="password_confirmation" class="tt-input" required></div>
            </div>
            <div class="tt-form-actions tt-form-actions--end"><button class="tt-btn tt-btn--primary" type="submit">Update Password</button></div>
        </x-card>
    </form>
@endsection
