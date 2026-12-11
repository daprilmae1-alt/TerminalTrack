@extends('layouts.app')

@section('title', 'Edit Announcement')

@section('content')
    {{-- BREADCRUMB --}}
    <nav class="ee-crumbs">
        <a href="#">Announcements</a>
        <span>/</span>
        <a href="{{ route('announcements.index') }}">Announcements</a>
        <span>/</span>
        <strong>Edit Announcement</strong>
    </nav>

    <x-page-banner title="Edit Announcement" subtitle="Update announcement information." />

    @if ($errors->any())
        <div class="ee-alert">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('announcements.update', $announcement['id']) }}" method="POST">
        @csrf
        @method('PUT')

        <x-card title="Announcement Information" icon="bi-megaphone">
            <div class="ee-grid">

                <div class="tt-field ee-span2">
                    <label for="title">Title <span class="ee-req">*</span></label>
                    <input type="text" id="title" name="title" class="tt-input"
                           value="{{ old('title', $announcement['title']) }}">
                </div>

                <div class="tt-field">
                    <label for="type">Type <span class="ee-req">*</span></label>
                    <select id="type" name="type" class="tt-select">
                        @foreach ($types as $t)
                            <option value="{{ $t }}" @selected(old('type', $announcement['type']) === $t)>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label for="status">Status <span class="ee-req">*</span></label>
                    <select id="status" name="status" class="tt-select">
                        @foreach ($statuses as $s)
                            <option value="{{ $s }}" @selected(old('status', $announcement['status']) === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field ee-span2">
                    <label for="published">Publish Date</label>
                    <input type="date" id="published" name="published" class="tt-input"
                           value="{{ old('published', $announcement['published']) }}">
                </div>

                <div class="tt-field ee-span2">
                    <label for="message">Message <span class="ee-req">*</span></label>
                    <textarea id="message" name="message" rows="4" class="tt-input"
                              placeholder="Enter message">{{ old('message', $announcement['message']) }}</textarea>
                </div>
            </div>

            <div class="ee-actions">
                <small class="ee-note">Fields marked <span class="ee-req">*</span> are required.</small>
                <div class="ee-buttons">
                    <a href="{{ route('announcements.index') }}" class="tt-btn ee-cancel">Cancel</a>
                    <button type="submit" class="tt-btn tt-btn--primary">
                        <i class="bi bi-floppy"></i> Save Changes
                    </button>
                </div>
            </div>
        </x-card>
    </form>
@endsection