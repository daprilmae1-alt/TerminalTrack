@extends('layouts.portal')
@section('title', 'Complaints')
@section('content')
<x-tt.hero title="Complaints" text="Share your concerns and help us serve you better."/>
<div class="grid g4">
    <x-tt.stat icon="📋" color="in" label="Total Complaints" :value="$items->count()"/>
    <x-tt.stat icon="🕒" color="pu" label="In Progress" :value="$by['In Progress'] ?? 0"/>
    <x-tt.stat icon="✔️" color="ok" label="Resolved" :value="$by['Resolved'] ?? 0"/>
    <x-tt.stat icon="❌" color="er" label="Overdue" :value="0"/>
</div>
<div class="card" style="margin-bottom:14px"><h3>📋 Recent Complaints <button class="btn" onclick="document.getElementById('new').showModal()">+ New</button></h3>
    <div class="wrap"><table><tr><th>Complaint ID</th><th>Subject</th><th>Category</th><th>Date Submitted</th><th>Status</th><th>Action</th></tr>
    @forelse ($items as $c)
        <tr><td>{{ $c->code }}</td><td>{{ $c->subject }}</td><td>{{ $c->category }}</td><td>{{ $c->created_at->format('M j, Y h:i A') }}</td><td><x-tt.pill :s="$c->status"/></td>
        <td>@if ($c->status !== 'Resolved')<form method="POST" action="{{ route('user.complaints.resolve', $c) }}">@csrf @method('PATCH')<button class="btn o s">Resolve</button></form>@endif</td></tr>
    @empty <tr><td colspan="6">No complaints yet.</td></tr> @endforelse
    </table></div></div>
<div class="grid g2">
    <div class="card"><h3>🏆 Complaints by Category</h3><x-tt.donut :items="$byCat" label="Total Complaints"/></div>
    <x-tt.qa :items="[['📋','Submit Complaint','#new'],['🎫','My Bookings',route('user.bookings.index')],['📢','Announcements',route('user.announcements.index')],['💼','Lost & Found',route('user.lost.index')]]"/>
</div>
<dialog id="new"><h3>💬 Submit Complaint</h3>
    <form method="POST" action="{{ route('user.complaints.store') }}">@csrf
        <label>Subject</label><input name="subject" required maxlength="120">
        <label>Category</label><select name="category">@foreach ($categories as $c)<option>{{ $c }}</option>@endforeach</select>
        <label>Details</label><textarea name="details" rows="3"></textarea>
        <div class="acts"><button type="button" class="btn o" onclick="this.closest('dialog').close()">Cancel</button><button class="btn">Submit</button></div></form></dialog>
@endsection
