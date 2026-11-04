@extends('layouts.portal')
@section('title', 'Lost & Found')
@section('content')
<x-tt.hero title="Lost & Found" text="Report or claim lost items. We're here to help you find what you've lost."/>
<div class="grid g4">
    <x-tt.stat icon="💼" color="in" label="Total Reports" :value="$total"/>
    <x-tt.stat icon="✔️" color="ok" label="Found Items" :value="$by['Found'] ?? 0"/>
    <x-tt.stat icon="🕒" color="pu" label="Pending Claims" :value="$by['Pending'] ?? 0"/>
    <x-tt.stat icon="❌" color="er" label="Unclaimed Items" :value="$by['Unclaimed'] ?? 0"/>
</div>
<div class="card" style="margin-bottom:14px"><h3>💼 Recent Lost &amp; Found Reports <button class="btn" onclick="document.getElementById('report').showModal()">+ Report</button></h3>
    <div class="wrap"><table><tr><th>Item Name</th><th>Category</th><th>Found Location</th><th>Date</th><th>Status</th><th>Action</th></tr>
    @foreach ($items as $i)
        <tr><td>{{ $i->item_name }}</td><td>{{ $i->category }}</td><td>{{ $i->location }}</td><td>{{ $i->created_at->format('M j, Y h:i A') }}</td><td><x-tt.pill :s="$i->status"/></td>
        <td>@if ($i->status === 'Found')<form method="POST" action="{{ route('user.lost.claim', $i) }}">@csrf @method('PATCH')<button class="btn o s">Claim</button></form>@endif</td></tr>
    @endforeach</table></div></div>
<div class="grid g2">
    <div class="card"><h3>💼 Item Categories</h3><x-tt.donut :items="$byCat" label="Total Reports"/></div>
    <x-tt.qa :items="[['💼','Report Lost Item','#report'],['🎫','My Bookings',route('user.bookings.index')],['📢','Announcements',route('user.announcements.index')],['💬','Complaints',route('user.complaints.index')]]"/>
</div>
<dialog id="report"><h3>💼 Report Lost Item</h3>
    <form method="POST" action="{{ route('user.lost.store') }}">@csrf
        <label>Item name</label><input name="item_name" required maxlength="100">
        <label>Category</label><select name="category">@foreach ($categories as $c)<option>{{ $c }}</option>@endforeach</select>
        <label>Location</label><input name="location" required placeholder="e.g. Platform 2">
        <div class="acts"><button type="button" class="btn o" onclick="this.closest('dialog').close()">Cancel</button><button class="btn">Submit</button></div></form></dialog>
@endsection
