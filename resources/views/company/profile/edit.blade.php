@extends('layouts.company')
@section('title', 'Profile')

@section('content')
@include('company._banner', [
    'title' => 'Profile',
    'sub'   => 'Manage your account details and password.',
])

<div class="co-pf-grid">

  {{-- Summary card --}}
  <aside class="tt-card co-pf-card">
    <div class="co-pf-avatar"><i class="bi bi-person"></i></div>
    <h3>{{ $user->name }}</h3>
    <p class="co-pf-muted">{{ $user->company_name ?: '—' }}</p>
    <span class="co-pf-badge">Active account</span>
    <hr>
    <p><i class="bi bi-envelope"></i> {{ $user->email ?: '—' }}</p>
    <p><i class="bi bi-geo-alt"></i> {{ $user->address ?: '—' }}</p>
  </aside>

  <div>
    {{-- Personal information --}}
    <form method="POST" action="{{ route('company.profile.update') }}" class="tt-card">
      @csrf
      @method('PUT')
      <div class="tt-card__head"><i class="bi bi-person"></i><h3>Personal Information</h3></div>

      <div class="co-set-row">
        <div class="tt-field">
          <label for="name">Full Name</label>
          <input id="name" name="name" type="text" class="tt-input @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
          @error('name')<span class="tt-error">{{ $message }}</span>@enderror
        </div>
        <div class="tt-field">
          <label for="email">Email Address</label>
          <input id="email" name="email" type="email" class="tt-input @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" placeholder="you@example.com" required>
          @error('email')<span class="tt-error">{{ $message }}</span>@enderror
        </div>
      </div>

      <div class="co-set-row">
        <div class="tt-field">
          <label for="phone">Phone Number</label>
          <input id="phone" name="phone" type="text" class="tt-input" value="{{ old('phone', $user->phone) }}" placeholder="09XX XXX XXXX">
        </div>
        <div class="tt-field">
          <label for="company_name">Company Name</label>
          <input id="company_name" name="company_name" type="text" class="tt-input" value="{{ old('company_name', $user->company_name) }}">
        </div>
      </div>

      <div class="tt-field">
        <label for="address">Terminal Address</label>
        <input id="address" name="address" type="text" class="tt-input" value="{{ old('address', $user->address) }}" placeholder="Terminal address">
      </div>

      <div class="tt-form-actions">
        <a href="{{ route('company.profile.edit') }}" class="tt-btn co-rp-outline">Cancel</a>
        <button type="submit" class="tt-btn tt-btn--primary">Save Changes</button>
      </div>
    </form>

    {{-- Change password --}}
    <form method="POST" action="{{ route('company.profile.password') }}" class="tt-card co-card--spaced">
      @csrf
      @method('PUT')
      <div class="tt-card__head"><i class="bi bi-lock"></i><h3>Change Password</h3></div>

      <div class="tt-field">
        <label for="current_password">Current Password</label>
        <input id="current_password" name="current_password" type="password" class="tt-input @error('current_password') is-invalid @enderror" autocomplete="current-password">
        @error('current_password')<span class="tt-error">{{ $message }}</span>@enderror
      </div>

      <div class="co-set-row">
        <div class="tt-field">
          <label for="password">New Password</label>
          <input id="password" name="password" type="password" class="tt-input @error('password') is-invalid @enderror" autocomplete="new-password">
          @error('password')<span class="tt-error">{{ $message }}</span>@enderror
          <small class="co-pf-muted">Use at least 8 characters.</small>
        </div>
        <div class="tt-field">
          <label for="password_confirmation">Confirm New Password</label>
          <input id="password_confirmation" name="password_confirmation" type="password" class="tt-input" autocomplete="new-password">
        </div>
      </div>

      <div class="tt-form-actions">
        <button type="submit" class="tt-btn tt-btn--primary">Update Password</button>
      </div>
    </form>
  </div>
</div>
@endsection