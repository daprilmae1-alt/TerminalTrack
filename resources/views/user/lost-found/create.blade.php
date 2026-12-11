@extends('layouts.user')
@section('title', 'Report Lost Item')

@section('content')
    <x-page-banner title="Report a Lost Item" subtitle="Describe what you lost and where you last saw it." />

    <form method="POST" action="{{ route('user.lost-found.store') }}">
        @csrf
        <x-card title="Item Details" icon="bi-briefcase">
            <div class="tt-form-grid tt-form-grid--2">
                <div class="tt-field"><label for="item">Item Name</label><input id="item" name="item" class="tt-input" value="{{ old('item') }}" required></div>
                <div class="tt-field"><label for="category">Category</label>
                    <select id="category" name="category" class="tt-select" required>
                        <option value="">Select…</option>
                        @foreach ($categories as $c)<option @selected(old('category') === $c)>{{ $c }}</option>@endforeach
                    </select>
                </div>
                <div class="tt-field"><label for="location">Last Seen Location</label><input id="location" name="location" class="tt-input" value="{{ old('location') }}"></div>
                <div class="tt-field"><label for="found_on">Date Lost</label><input id="found_on" type="date" name="found_on" class="tt-input" max="{{ now()->toDateString() }}" value="{{ old('found_on') }}"></div>
            </div>
            <div class="tt-form-actions tt-form-actions--end">
                <a href="{{ route('user.lost-found.index') }}" class="tt-btn tt-btn--ghost">Cancel</a>
                <button class="tt-btn tt-btn--primary" type="submit">Submit Report</button>
            </div>
        </x-card>
    </form>
@endsection
