@extends('layouts.app')

@section('title', 'New Complaint')

@section('content')
    <x-page-banner title="New Complaint" subtitle="Submit and record a passenger complaint." />

    @if ($errors->any())
        <div class="nc-alert">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('passengers.complaints.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <x-card title="Complaint Information" icon="bi-chat-dots">
            <div class="nc-fields">

                <div class="tt-field">
                    <label for="complaint_no">Complaint Number</label>
                    <input type="text" id="complaint_no" class="tt-input" value="{{ $nextNo }}" readonly>
                </div>

                <div class="tt-field">
                    <label for="passenger">Passenger Name</label>
                    <select id="passenger" name="passenger" class="tt-select" required>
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
                           placeholder="Enter contact number" value="{{ old('contact') }}" required>
                </div>

                <div class="tt-field">
                    <label for="subject">Complaint Subject</label>
                    <select id="subject" name="subject" class="tt-select" required>
                        <option value="">Select subject</option>
                        @foreach ($subjects as $s)
                            <option value="{{ $s }}" @selected(old('subject') === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label for="date_filed">Date Filed</label>
                    <input type="date" id="date_filed" name="date_filed" class="tt-input"
                           max="{{ date('Y-m-d') }}" value="{{ old('date_filed', date('Y-m-d')) }}" required>
                </div>

                <div class="tt-field">
                    <label for="route">Route</label>
                    <select id="route" name="route" class="tt-select">
                        <option value="">Select route</option>
                        @foreach ($routes as $r)
                            <option value="{{ $r }}" @selected(old('route') === $r)>{{ $r }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label for="priority">Priority</label>
                    <select id="priority" name="priority" class="tt-select" required>
                        <option value="">Select priority</option>
                        @foreach ($priorities as $p)
                            <option value="{{ $p }}" @selected(old('priority') === $p)>{{ $p }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="tt-select" required>
                        <option value="">Select status</option>
                        @foreach ($statuses as $s)
                            <option value="{{ $s }}" @selected(old('status', 'Open') === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field nc-full">
                    <label for="description">Complaint Description</label>
                    <textarea id="description" name="description" class="tt-input" rows="4"
                              placeholder="Describe the complaint in detail..." required>{{ old('description') }}</textarea>
                </div>

                <div class="tt-field nc-full">
                    <label for="attachment"><i class="bi bi-paperclip"></i> Attachment</label>
                    <label for="attachment" class="nc-upload" id="uploadBox">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <span id="uploadText">Upload supporting image or document (optional)</span>
                    </label>
                    <input type="file" id="attachment" name="attachment" class="nc-file"
                           accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                </div>
            </div>

            <div class="nc-actions">
                <a href="{{ route('passengers.complaints') }}" class="tt-btn nc-cancel">
                    <i class="bi bi-chevron-left"></i> Cancel
                </a>
                <button type="submit" class="tt-btn tt-btn--primary">
                    <i class="bi bi-send"></i> Submit Complaint
                </button>
            </div>
        </x-card>
    </form>

    <style>
        .nc-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem 1.5rem; }
        .nc-full { grid-column: 1 / -1; }
        input[readonly].tt-input { background: #e9eef5; }
        .nc-upload { display: flex; align-items: center; justify-content: center; gap: .6rem; padding: 1rem; border: 1.5px dashed #9bb8e0; border-radius: 8px; background: #f7faff; color: #0a5bd3; cursor: pointer; }
        .nc-upload:hover { background: #eef4fd; }
        .nc-upload i { font-size: 1.6rem; }
        .nc-file { position: absolute; width: 1px; height: 1px; opacity: 0; overflow: hidden; }
        .nc-actions { display: flex; justify-content: flex-end; gap: .75rem; margin-top: 1.25rem; }
        .nc-cancel { background: #fff; color: #0a5bd3; border: 1.5px solid #0a5bd3; text-decoration: none; }
        .nc-cancel:hover { background: #eef4fd; color: #0a5bd3; }
        .nc-alert { margin-bottom: 1rem; padding: .8rem 1rem; background: #fdecec; border: 1px solid #f5c2c2; border-radius: 8px; color: #8a1f1f; }
        .nc-alert ul { margin: .4rem 0 0 1.1rem; padding: 0; }
        @media (max-width: 900px) {
            .nc-fields { grid-template-columns: 1fr; }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passenger = document.getElementById('passenger');
            const contact   = document.getElementById('contact');
            const file      = document.getElementById('attachment');
            const fileText  = document.getElementById('uploadText');

            passenger.addEventListener('change', function () {
                const selected = passenger.options[passenger.selectedIndex];
                contact.value = selected.dataset.contact || '';
            });

            file.addEventListener('change', function () {
                fileText.textContent = file.files.length
                    ? file.files[0].name
                    : 'Upload supporting image or document (optional)';
            });
        });
    </script>
@endsection