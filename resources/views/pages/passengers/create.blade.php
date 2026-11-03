@extends('layouts.app')

@section('title', 'Add Passenger')

@section('content')
    <x-page-banner title="Add Passenger" subtitle="Register a new passenger and save their information." />

    @if ($errors->any())
        <div class="ap-alert">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('passengers.store') }}" method="POST">
        @csrf

        <x-card title="Passenger Information" icon="bi-people">
            <div class="ap-fields">

                <div class="tt-field">
                    <label for="name">Passenger Name</label>
                    <input type="text" id="name" name="name" class="tt-input"
                           placeholder="Enter full name" value="{{ old('name') }}" required>
                </div>

                <div class="tt-field">
                    <label for="contact">Contact Number</label>
                    <input type="tel" id="contact" name="contact" class="tt-input"
                           placeholder="Enter mobile number" value="{{ old('contact') }}" required>
                </div>

                <div class="tt-field">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="tt-input"
                           placeholder="Enter email address" value="{{ old('email') }}">
                </div>

                <div class="tt-field">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" class="tt-input"
                           placeholder="Enter complete address" value="{{ old('address') }}">
                </div>

                <div class="tt-field">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender" class="tt-select">
                        <option value="">Select gender</option>
                        @foreach (['Male', 'Female', 'Other'] as $g)
                            <option value="{{ $g }}" @selected(old('gender') === $g)>{{ $g }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label for="birthdate">Date of Birth</label>
                    <input type="date" id="birthdate" name="birthdate" class="tt-input"
                           max="{{ date('Y-m-d') }}" value="{{ old('birthdate') }}">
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
                    <label for="status">Passenger Status</label>
                    <select id="status" name="status" class="tt-select">
                        @foreach (['Active', 'Inactive'] as $s)
                            <option value="{{ $s }}" @selected(old('status', 'Active') === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- EMERGENCY CONTACT --}}
            <div class="ap-emergency">
                <div class="ap-emergency__head">
                    <i class="bi bi-telephone"></i> Emergency Contact
                </div>

                <div class="ap-fields ap-emergency__body">
                    <div class="tt-field">
                        <label for="emergency_name">Emergency Contact Name</label>
                        <input type="text" id="emergency_name" name="emergency_name" class="tt-input"
                               placeholder="Enter emergency contact name" value="{{ old('emergency_name') }}">
                    </div>

                    <div class="tt-field">
                        <label for="emergency_contact">Emergency Contact Number</label>
                        <input type="tel" id="emergency_contact" name="emergency_contact" class="tt-input"
                               placeholder="Enter emergency contact number" value="{{ old('emergency_contact') }}">
                    </div>
                </div>
            </div>

            <div class="ap-actions">
                <a href="{{ route('passengers.index') }}" class="tt-btn ap-cancel">
                    <i class="bi bi-x-lg"></i> Cancel
                </a>
                <button type="submit" class="tt-btn tt-btn--primary">
                    <i class="bi bi-save"></i> Save Passenger
                </button>
            </div>
        </x-card>
    </form>

    <style>
        .ap-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem 1.5rem; }
        .ap-emergency { margin-top: 1.25rem; border: 1px solid #dbe6f5; border-radius: 10px; overflow: hidden; }
        .ap-emergency__head { display: flex; align-items: center; gap: .6rem; padding: .75rem 1rem; background: #dfeafb; color: #0a3d8f; font-size: 1.1rem; font-weight: 700; }
        .ap-emergency__head i { font-size: 1.3rem; color: #0a5bd3; }
        .ap-emergency__body { padding: 1rem; }
        .ap-actions { display: flex; justify-content: flex-end; gap: .75rem; margin-top: 1.25rem; }
        .ap-cancel { background: #fff; color: #0a5bd3; border: 1.5px solid #0a5bd3; text-decoration: none; }
        .ap-cancel:hover { background: #eef4fd; color: #0a5bd3; }
        .ap-alert { margin-bottom: 1rem; padding: .8rem 1rem; background: #fdecec; border: 1px solid #f5c2c2; border-radius: 8px; color: #8a1f1f; }
        .ap-alert ul { margin: .4rem 0 0 1.1rem; padding: 0; }
        @media (max-width: 900px) {
            .ap-fields { grid-template-columns: 1fr; }
        }
    </style>
@endsection