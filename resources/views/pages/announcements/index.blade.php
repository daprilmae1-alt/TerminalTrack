@extends('layouts.app')

@section('title', 'Announcements')

@section('content')
    <x-page-banner title="Announcements" subtitle="Create and manage announcements for passengers and staff." />

    <x-filter-bar>
        <div class="tt-field" style="flex: 2 1 240px">
            <label for="q">Search announcement title or message...</label>
            <input type="text" id="q" name="q" class="tt-input" placeholder="Enter title or message..." value="{{ request('q') }}">
        </div>
        <div class="tt-field">
            <label for="type">Type</label>
            <select id="type" name="type" class="tt-select">
                <option value="">All Types</option>
                @foreach ($types as $type)
                    <option @selected(request('type') === $type)>{{ $type }}</option>
                @endforeach
            </select>
        </div>
        <div class="tt-field">
            <label for="status">Status</label>
            <select id="status" name="status" class="tt-select">
                <option value="">All Status</option>
                @foreach ($statuses as $status)
                    <option @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="tt-field">
            <label for="date">Date Range</label>
            <div class="tt-input-icon">
                <i class="bi bi-calendar3"></i>
                <input type="text" id="date" name="date" class="tt-input" placeholder="Select date range" value="{{ request('date') }}">
            </div>
        </div>
    </x-filter-bar>

    @if (session('success'))
        <div class="tt-alert">{{ session('success') }}</div>
    @endif

    <x-card title="Announcements" icon="bi-megaphone">
        <x-slot:actions>
            <a href="{{ route('announcements.create') }}" class="tt-btn tt-btn--primary">
                <i class="bi bi-plus-lg"></i> Add Announcement
            </a>
        </x-slot:actions>

        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Title</th><th>Message</th><th>Type</th><th>Publish Date</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($announcements as $a)
                        <tr>
                            <td class="tt-num">{{ $loop->iteration }}</td>
                            <td>{{ $a['title'] }}</td>
                            <td><div class="tt-clamp">{{ $a['message'] }}</div></td>
                            <td><x-status-badge :status="$a['type']" /></td>
                            <td>{{ $a['published'] }}</td>
                            <td><x-status-badge :status="$a['status']" /></td>
                            <td>
                                <div class="ann-actions">
                                    <x-row-actions :view="false" :edit="route('announcements.edit', $a['id'] ?? $loop->iteration)" />

                                    <form action="{{ route('announcements.destroy', $a['id'] ?? $loop->iteration) }}" method="POST"
                                          onsubmit="return confirm('Delete this announcement?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="tt-btn" title="Delete"
                                                style="height:32px;padding:0 12px;background:#ef4444;color:#fff;border:0;border-radius:6px;cursor:pointer">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="tt-empty">No announcements found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection