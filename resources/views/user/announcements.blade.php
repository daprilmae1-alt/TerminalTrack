@extends('layouts.user')
@section('title', 'Announcements')

@section('content')
    <x-page-banner title="Announcements" subtitle="Stay updated with the latest news, advisories, and important information from the bus terminal." />

    <x-card title="Announcements" icon="bi-megaphone">
        <x-slot:actions>
            <form method="GET" style="display:flex;gap:6px">
                <input type="text" name="q" class="tt-input" placeholder="Search announcements..." value="{{ request('q') }}">
            </form>
        </x-slot:actions>

        @forelse ($announcements as $a)
            <div class="pp-ann">
                <span class="pp-ann__ico"><i class="bi {{ in_array($a->type, ['Urgent', 'Emergency']) ? 'bi-exclamation-triangle' : 'bi-bus-front' }}"></i></span>
                <div class="pp-ann__body">
                    <h4>{{ $a->title }}</h4>
                    <p>{{ $a->message }}</p>
                    <small><i class="bi bi-calendar3"></i> {{ $a->published_at->format('M j, Y') }}</small>
                </div>
                <x-status-badge :status="$a->type" />
            </div>
        @empty
            <p class="tt-empty">No announcements found.</p>
        @endforelse

        {{ $announcements->links() }}
    </x-card>
@endsection
