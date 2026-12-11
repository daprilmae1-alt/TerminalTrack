@extends('layouts.app')

@section('title', 'Add New User')

@section('content')
    <x-page-banner title="Add New User" subtitle="Create a user account and assign system access." />

    {{-- BREADCRUMB --}}
    <nav class="au-crumbs">
        <a href="#">User Management</a>
        <span>/</span>
        <a href="{{ route('users.index') }}">Users</a>
        <span>/</span>
        <strong>Add User</strong>
    </nav>

    @if ($errors->any())
        <div class="au-alert">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.store') }}" method="POST" id="userForm" autocomplete="off">
        @csrf

        <x-card title="User Information" icon="bi-people">
            <div class="au-grid">

                {{-- LEFT COLUMN --}}
                <div class="au-col">
                    <div class="tt-field">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" class="tt-input"
                               placeholder="Enter full name" value="{{ old('name') }}">
                    </div>

                    <div class="tt-field">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="tt-input"
                               placeholder="Enter email address" value="{{ old('email') }}">
                    </div>

                    <div class="tt-field">
                        <label for="contact">Contact Number</label>
                        <input type="text" id="contact" name="contact" class="tt-input"
                               placeholder="Enter contact number" value="{{ old('contact') }}">
                    </div>

                    <div class="tt-field">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" class="tt-input"
                               placeholder="Enter username" value="{{ old('username') }}">
                    </div>
                </div>

                {{-- RIGHT COLUMN --}}
                <div class="au-col">
                    <div class="tt-field">
                        <label for="position">Position</label>
                        <select id="position" name="position" class="tt-select">
                            <option value="">Select position</option>
                            @foreach ($positions as $value => $label)
                                <option value="{{ $value }}" @selected(old('position') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="au-chips">
                            @foreach ($positions as $value => $label)
                                <button type="button" class="au-chip" data-value="{{ $value }}">{{ $label }}</button>
                                @if (! $loop->last)<span class="au-sep">|</span>@endif
                            @endforeach
                        </div>
                    </div>

                    <div class="tt-field">
                        <label for="password">Temporary Password</label>
                        <div class="au-pass">
                            <input type="password" id="password" name="password" class="tt-input"
                                   placeholder="Enter password">
                            <button type="button" class="au-eye" data-target="password" aria-label="Show password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <small class="au-help">Use at least 8 characters with letters and numbers.</small>
                    </div>

                    <div class="tt-field">
                        <label for="password_confirmation">Confirm Password</label>
                        <div class="au-pass">
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="tt-input" placeholder="Confirm password">
                            <button type="button" class="au-eye" data-target="password_confirmation" aria-label="Show password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <small class="au-help au-error" id="auMatch" hidden>Passwords do not match.</small>
                    </div>

                    <div class="tt-field">
                        <label for="status">Account Status</label>
                        <select id="status" name="status" class="tt-select">
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', 'active') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- ADDRESS (full width) --}}
                <div class="tt-field au-span2">
                    <label for="address">Address (optional)</label>
                    <textarea id="address" name="address" rows="3" class="tt-input"
                              placeholder="Enter complete address (optional)">{{ old('address') }}</textarea>
                </div>
            </div>

            <div class="au-actions">
                <a href="{{ route('users.index') }}" class="tt-btn au-cancel">Cancel</a>
                <button type="submit" class="tt-btn tt-btn--primary">
                    <i class="bi bi-floppy"></i> Save User
                </button>
            </div>
        </x-card>
    </form>

    <script>
        (function () {
            const position = document.getElementById('position');
            const pass     = document.getElementById('password');
            const confirm  = document.getElementById('password_confirmation');
            const match    = document.getElementById('auMatch');

            // Quick-pick links under Position
            document.querySelectorAll('.au-chip').forEach(btn => {
                btn.addEventListener('click', () => {
                    position.value = btn.dataset.value;
                });
            });

            // Show / hide password
            document.querySelectorAll('.au-eye').forEach(btn => {
                btn.addEventListener('click', () => {
                    const input = document.getElementById(btn.dataset.target);
                    const show  = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    btn.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
                });
            });

            // Live password match check
            function checkMatch() {
                match.hidden = !confirm.value || pass.value === confirm.value;
            }
            pass.addEventListener('input', checkMatch);
            confirm.addEventListener('input', checkMatch);

            document.getElementById('userForm').addEventListener('submit', e => {
                if (pass.value !== confirm.value) {
                    e.preventDefault();
                    match.hidden = false;
                    confirm.focus();
                }
            });
        })();
    </script>
@endsection