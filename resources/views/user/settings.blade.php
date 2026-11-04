@extends('layouts.portal')
@section('title', 'Settings')
@section('content')
<x-tt.hero title="Settings" text="Manage your account settings, preferences, and system configurations."/>
<form method="POST" action="{{ route('user.settings.update') }}">@csrf @method('PUT')
<div class="grid g2">
    <div class="card"><h3>🔔 Notification Settings</h3>
        @foreach (['booking_updates' => ['Booking Updates', 'Get notified about your trips'], 'announcements' => ['Announcements', 'Receive system announcements'], 'promotions' => ['Promotions', 'Get the latest offers and news']] as $k => [$t, $d])
            <div class="row"><span><b>{{ $t }}</b><small>{{ $d }}</small></span><label class="tg" style="margin:0"><input type="checkbox" name="{{ $k }}" value="1" @checked($u->setting($k))></label></div>
        @endforeach</div>
    <div class="card"><h3>🛡️ Privacy &amp; Security</h3>
        <div class="row"><span><b>Two-Factor Authentication</b><small>Add extra layer of security</small></span><label class="tg" style="margin:0"><input type="checkbox" name="two_factor" value="1" @checked($u->setting('two_factor'))></label></div>
        <a class="row" href="{{ route('user.profile.show') }}"><span><b>Change Password</b><small>Keep your account secure</small></span>›</a>
        <a class="row" href="{{ route('user.profile.show') }}"><span><b>Personal Information</b><small>Update your name, email, and contact details</small></span>›</a></div>
</div>
<div class="card"><h3>🎚️ App Preferences</h3>
    <div class="row"><span><b>Language</b><small>{{ $u->setting('language') }}</small></span></div>
    <div class="row"><span><b>Time Zone</b><small>{{ $u->setting('timezone') }}</small></span></div>
    <div class="row"><span><b>Theme</b><small>Choose light or dark mode</small></span>
        <select name="theme" style="width:140px"><option value="light" @selected($u->setting('theme') === 'light')>Light Mode</option><option value="dark" @selected($u->setting('theme') === 'dark')>Dark Mode</option></select></div>
    <div class="acts"><button class="btn">Save Settings</button></div></div>
</form>
@endsection
