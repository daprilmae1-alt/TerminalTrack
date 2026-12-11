@extends('layouts.app')

@section('title', 'View Complaint')

@section('content')
    <x-page-banner title="View Complaint" subtitle="Details of the passenger complaint." />

    @if (session('success'))
        <div class="cv-success">{{ session('success') }}</div>
    @endif

    <x-card title="Complaint Information" icon="bi-chat-left">
        <div class="cv-fields">
            <div class="tt-field">
                <label>Complaint No.</label>
                <div class="cv-value">{{ $complaint['no'] }}</div>
            </div>
            <div class="tt-field">
                <label>Date Filed</label>
                <div class="cv-value">{{ $complaint['date'] }}</div>
            </div>
            <div class="tt-field">
                <label>Passenger Name</label>
                <div class="cv-value">{{ $complaint['passenger'] }}</div>
            </div>
            <div class="tt-field">
                <label>Contact Number</label>
                <div class="cv-value">{{ $complaint['contact'] ?? '—' }}</div>
            </div>
            <div class="tt-field">
                <label>Subject</label>
                <div class="cv-value">{{ $complaint['subject'] }}</div>
            </div>
            <div class="tt-field">
                <label>Route</label>
                <div class="cv-value">{{ $complaint['route'] ?? '—' }}</div>
            </div>
            <div class="tt-field">
                <label>Priority</label>
                <div class="cv-value">{{ $complaint['priority'] ?? '—' }}</div>
            </div>
            <div class="tt-field">
                <label>Status</label>
                <div class="cv-value"><x-status-badge :status="$complaint['status']" /></div>
            </div>
            <div class="tt-field cv-full">
                <label>Description</label>
                <div class="cv-value">{{ $complaint['description'] ?? '—' }}</div>
            </div>
            @if (! empty($complaint['attachment']))
                <div class="tt-field cv-full">
                    <label>Attachment</label>
                    <div class="cv-value">
                        <a href="{{ asset('storage/' . $complaint['attachment']) }}" target="_blank">
                            <i class="bi bi-paperclip"></i> View attachment
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <div class="cv-actions">
            <a href="{{ route('passengers.complaints') }}" class="tt-btn cv-back">
                <i class="bi bi-arrow-left"></i> Back
            </a>

            @if ($complaint['status'] !== 'Resolved')
                <form action="{{ route('passengers.complaints.resolve', $complaint['no']) }}" method="POST"
                      onsubmit="return confirm('Mark this complaint as resolved?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="tt-btn tt-btn--primary">
                        <i class="bi bi-check-lg"></i> Resolve
                    </button>
                </form>
            @endif
        </div>
    </x-card>
@endsection