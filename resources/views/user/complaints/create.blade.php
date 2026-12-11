@extends('layouts.user')
@section('title', 'Submit Complaint')

@section('content')
    <x-page-banner title="Submit a Complaint" subtitle="Tell us what went wrong so we can fix it." />

    <form method="POST" action="{{ route('user.complaints.store') }}">
        @csrf
        <x-card title="Complaint Details" icon="bi-chat-left-text">
            <div class="tt-form-grid tt-form-grid--2">
                <div class="tt-field"><label for="subject">Subject</label><input id="subject" name="subject" class="tt-input" value="{{ old('subject') }}" required></div>
                <div class="tt-field"><label for="category">Category</label>
                    <select id="category" name="category" class="tt-select" required>
                        <option value="">Select…</option>
                        @foreach ($categories as $c)<option @selected(old('category') === $c)>{{ $c }}</option>@endforeach
                    </select>
                </div>
                <div class="tt-field" style="grid-column:1/-1"><label for="description">Description</label>
                    <textarea id="description" name="description" class="tt-textarea" rows="5" required>{{ old('description') }}</textarea>
                </div>
            </div>
            <div class="tt-form-actions tt-form-actions--end">
                <a href="{{ route('user.complaints.index') }}" class="tt-btn tt-btn--ghost">Cancel</a>
                <button class="tt-btn tt-btn--primary" type="submit">Submit</button>
            </div>
        </x-card>
    </form>
@endsection
