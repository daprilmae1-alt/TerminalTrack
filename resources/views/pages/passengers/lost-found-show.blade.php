@extends('layouts.app')

@section('title', 'View Lost & Found Item')

@section('content')
    <x-page-banner title="View Lost & Found Item" subtitle="Details of the reported item." />

    <x-card title="Item Information" icon="bi-search">
        <div class="lf-fields">
            <div class="tt-field">
                <label>Reference Number</label>
                <div class="lf-value">{{ $item['ref'] }}</div>
            </div>
            <div class="tt-field">
                <label>Item Name</label>
                <div class="lf-value">{{ $item['item'] }}</div>
            </div>
            <div class="tt-field">
                <label>Item Category</label>
                <div class="lf-value">{{ $item['category'] ?? '—' }}</div>
            </div>
            <div class="tt-field">
                <label>Passenger Name</label>
                <div class="lf-value">{{ $item['passenger'] ?: '—' }}</div>
            </div>
            <div class="tt-field">
                <label>Contact Number</label>
                <div class="lf-value">{{ $item['contact'] ?? '—' }}</div>
            </div>
            <div class="tt-field">
                <label>Date Reported</label>
                <div class="lf-value">{{ $item['date'] }}</div>
            </div>
            <div class="tt-field">
                <label>Location Found/Reported</label>
                <div class="lf-value">{{ $item['location'] ?? '—' }}</div>
            </div>
            <div class="tt-field">
                <label>Item Status</label>
                <div class="lf-value"><x-status-badge :status="$item['status']" /></div>
            </div>
            <div class="tt-field lf-full">
                <label>Description</label>
                <div class="lf-value">{{ $item['description'] ?? '—' }}</div>
            </div>
        </div>
    </x-card>

    <div class="lf-gap"></div>

    <x-card title="Claim / Finder Details" icon="bi-people">
        <div class="lf-fields">
            <div class="tt-field">
                <label>Finder or Claimant Name</label>
                <div class="lf-value">{{ $item['finder_name'] ?? '—' }}</div>
            </div>
            <div class="tt-field">
                <label>Contact Number</label>
                <div class="lf-value">{{ $item['finder_contact'] ?? '—' }}</div>
            </div>
            <div class="tt-field lf-full">
                <label>Notes</label>
                <div class="lf-value">{{ $item['notes'] ?? '—' }}</div>
            </div>
        </div>

        <div class="lf-actions">
            <a href="{{ route('passengers.lost-found') }}" class="tt-btn lf-cancel">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </x-card>
@endsection