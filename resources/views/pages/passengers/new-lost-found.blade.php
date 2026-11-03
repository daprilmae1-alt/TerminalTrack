@extends('layouts.app')

@section('title', 'Add Lost & Found Item')

@section('content')
    <x-page-banner title="Add Lost & Found Item" subtitle="Record a newly reported lost or found item." />

    @if ($errors->any())
        <div class="lf-alert">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('passengers.lost-found.store') }}" method="POST">
        @csrf

        {{-- ITEM INFORMATION --}}
        <x-card title="Item Information" icon="bi-search">
            <div class="lf-fields lf-fields--2">

                <div class="tt-field">
                    <label for="ref">Reference Number</label>
                    <input type="text" id="ref" class="tt-input" value="{{ $nextRef }}" readonly>
                </div>

                <div class="tt-field">
                    <label for="item">Item Name</label>
                    <input type="text" id="item" name="item" class="tt-input"
                           placeholder="Enter item name" value="{{ old('item') }}" required>
                </div>

                <div class="tt-field">
                    <label for="category">Item Category</label>
                    <select id="category" name="category" class="tt-select" required>
                        <option value="">Select category</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c }}" @selected(old('category') === $c)>{{ $c }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label for="passenger">Passenger Name</label>
                    <select id="passenger" name="passenger" class="tt-select">
                        <option value="">Select passenger</option>
                        @foreach ($passengers as $p)
                            <option value="{{ $p['name'] }}" data-contact="{{ $p['contact'] }}"
                                    @selected(old('passenger') === $p['name'])>
                                {{ $p['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label for="contact">Contact Number</label>
                    <input type="tel" id="contact" name="contact" class="tt-input"
                           placeholder="Enter contact number" value="{{ old('contact') }}">
                </div>

                <div class="tt-field">
                    <label for="date_reported">Date Reported</label>
                    <input type="date" id="date_reported" name="date_reported" class="tt-input"
                           max="{{ date('Y-m-d') }}" value="{{ old('date_reported', date('Y-m-d')) }}" required>
                </div>

                <div class="tt-field">
                    <label for="location">Location Found/Reported</label>
                    <input type="text" id="location" name="location" class="tt-input"
                           placeholder="Enter location" value="{{ old('location') }}" required>
                </div>

                <div class="tt-field">
                    <label for="status">Item Status</label>
                    <select id="status" name="status" class="tt-select" required>
                        @foreach ($statuses as $s)
                            <option value="{{ $s }}" @selected(old('status', 'Found') === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field lf-full">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="tt-input" rows="3"
                              placeholder="Describe the item in detail...">{{ old('description') }}</textarea>
                </div>
            </div>
        </x-card>

        {{-- CLAIM / FINDER DETAILS --}}
        <div class="lf-gap"></div>

        <x-card title="Claim / Finder Details" icon="bi-people">
            <div class="lf-fields lf-fields--3">

                <div class="tt-field">
                    <label for="finder_name">Finder or Claimant Name</label>
                    <input type="text" id="finder_name" name="finder_name" class="tt-input"
                           placeholder="Enter name" value="{{ old('finder_name') }}">
                </div>

                <div class="tt-field">
                    <label for="finder_contact">Contact Number</label>
                    <input type="tel" id="finder_contact" name="finder_contact" class="tt-input"
                           placeholder="Enter contact number" value="{{ old('finder_contact') }}">
                </div>

                <div class="tt-field">
                    <label for="notes">Notes (Optional)</label>
                    <textarea id="notes" name="notes" class="tt-input" rows="2"
                              placeholder="Add any additional notes...">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="lf-actions">
                <a href="{{ route('passengers.lost-found') }}" class="tt-btn lf-cancel">
                    <i class="bi bi-x-lg"></i> Cancel
                </a>
                <button type="submit" class="tt-btn tt-btn--primary">
                    <i class="bi bi-save"></i> Save Item
                </button>
            </div>
        </x-card>
    </form>

    <style>
        .lf-fields { display: grid; gap: 1rem 1.5rem; }
        .lf-fields--2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .lf-fields--3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .lf-full { grid-column: 1 / -1; }
        .lf-gap { height: 1.25rem; }
        input[readonly].tt-input { background: #e9eef5; }
        .lf-actions { display: flex; justify-content: flex-end; gap: .75rem; margin-top: 1.25rem; }
        .lf-cancel { background: #fff; color: #0a5bd3; border: 1.5px solid #0a5bd3; text-decoration: none; }
        .lf-cancel:hover { background: #eef4fd; color: #0a5bd3; }
        .lf-alert { margin-bottom: 1rem; padding: .8rem 1rem; background: #fdecec; border: 1px solid #f5c2c2; border-radius: 8px; color: #8a1f1f; }
        .lf-alert ul { margin: .4rem 0 0 1.1rem; padding: 0; }
        @media (max-width: 900px) {
            .lf-fields--2, .lf-fields--3 { grid-template-columns: 1fr; }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passenger = document.getElementById('passenger');
            const contact   = document.getElementById('contact');

            passenger.addEventListener('change', function () {
                const selected = passenger.options[passenger.selectedIndex];
                contact.value = selected.dataset.contact || '';
            });
        });
    </script>
@endsection