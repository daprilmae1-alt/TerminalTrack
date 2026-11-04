@extends('layouts.portal')
@section('title', 'Announcements')
@section('content')
<x-tt.hero title="Announcements" text="Stay updated with the latest news, advisories, and important information from the bus terminal."/>
<div class="card"><h3>📢 Announcements
    <form method="GET" style="max-width:300px;width:100%"><input name="q" value="{{ $q }}" placeholder="🔍 Search announcements..."></form></h3>
    @php $tone = ['General' => 'in', 'Important' => 'wa', 'Notice' => 'er']; @endphp
    @forelse ($items as $a)
        <div class="ann"><div class="ic {{ $tone[$a->category] }}">{{ $a->icon }}</div>
            <div><b>{{ $a->title }}</b><p>{{ $a->body }}</p><small style="color:var(--mut)">📅 {{ $a->published_at->format('M j, Y') }}</small></div>
            <x-tt.pill :s="$a->category"/></div>
    @empty <p style="color:var(--mut)">No announcements found.</p> @endforelse
</div>
@endsection
