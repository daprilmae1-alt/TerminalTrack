@extends('layouts.portal')
@section('title', 'My Profile')
@section('content')
<x-tt.hero title="My Profile" text="Manage your account information, update your details, and keep your information secure."/>
<div class="card prof" style="margin-bottom:14px"><div class="av">{{ strtoupper(substr($u->name, 0, 1)) }}</div>
    <div style="flex:1"><h2 style="margin:0 0 6px">{{ $u->name }}</h2><div style="color:var(--mut)">✉️ {{ $u->email }}<br>📞 {{ $u->phone ?: '—' }}<br>👤 {{ $u->roleLabel() }}</div></div>
    <button class="btn o" onclick="document.getElementById('edit').showModal()">✎ Edit Profile</button></div>
<div class="grid g3">
    <x-tt.stat icon="🎫" color="in" label="Total Bookings" :value="$total"/>
    <x-tt.stat icon="✔️" color="ok" label="Completed Trips" :value="$completed"/>
    <x-tt.stat icon="🕒" color="pu" label="Pending Bookings" :value="$pending"/>
</div>
<div class="grid g2">
    <div class="card"><h3>👤 Personal Information</h3>
        @foreach (['Full Name' => $u->name, 'Email Address' => $u->email, 'Phone Number' => $u->phone ?: '—', 'Gender' => $u->gender ?: '—', 'Date of Birth' => $u->date_of_birth?->format('F j, Y') ?: '—'] as $k => $v)
            <small style="color:var(--mut)">{{ $k }}</small><div style="margin-bottom:8px"><b>{{ $v }}</b></div>
        @endforeach
        <button class="btn" onclick="document.getElementById('edit').showModal()">Edit</button></div>
    <div class="card"><h3>⚙️ Account Settings</h3>
        <div class="row" style="cursor:pointer" onclick="document.getElementById('pw').showModal()"><b>Change Password</b><span>›</span></div>
        <a class="row" href="{{ route('user.settings.show') }}"><b>Notification Preferences</b><span>›</span></a>
        <a class="row" href="{{ route('user.settings.show') }}"><b>Privacy Settings</b><span>›</span></a></div>
</div>
<div class="card"><h3>🕒 Recent Activity</h3>
    @foreach (auth()->user()->bookings()->with('trip.route')->latest()->take(3)->get() as $b)
        <div class="row"><span>🚌 <b>Booked a trip</b> <small style="display:inline;margin-left:8px">{{ $b->trip->route->name }} • {{ $b->created_at->format('M j, Y - h:i A') }}</small></span><x-tt.pill :s="$b->status"/></div>
    @endforeach
    <div class="row"><span>👤 <b>Updated profile information</b> <small style="display:inline;margin-left:8px">{{ $u->updated_at->format('M j, Y - h:i A') }}</small></span><x-tt.pill s="Completed"/></div></div>

<dialog id="edit"><h3>✎ Edit Profile</h3>
    <form method="POST" action="{{ route('user.profile.update') }}">@csrf @method('PUT')
        <label>Full name</label><input name="name" value="{{ old('name', $u->name) }}" required>
        <label>Email</label><input type="email" name="email" value="{{ old('email', $u->email) }}" required>
        <label>Phone</label><input name="phone" value="{{ old('phone', $u->phone) }}">
        <label>Gender</label><select name="gender">@foreach (['Male', 'Female', 'Other'] as $g)<option @selected($u->gender === $g)>{{ $g }}</option>@endforeach</select>
        <label>Date of birth</label><input type="date" name="date_of_birth" value="{{ old('date_of_birth', $u->date_of_birth?->format('Y-m-d')) }}">
        <div class="acts"><button type="button" class="btn o" onclick="this.closest('dialog').close()">Cancel</button><button class="btn">Save</button></div></form></dialog>
<dialog id="pw"><h3>🔒 Change Password</h3>
    <form method="POST" action="{{ route('user.profile.password') }}">@csrf @method('PUT')
        <label>Current password</label><input type="password" name="current_password" required>
        <label>New password (min 8)</label><input type="password" name="password" required>
        <label>Confirm new password</label><input type="password" name="password_confirmation" required>
        <div class="acts"><button type="button" class="btn o" onclick="this.closest('dialog').close()">Cancel</button><button class="btn">Update</button></div></form></dialog>
@endsection
