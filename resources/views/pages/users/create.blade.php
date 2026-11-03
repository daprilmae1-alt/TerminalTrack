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

    <style>
        .au-crumbs { display: flex; gap: .5rem; align-items: center; margin: 1rem 0; font-size: 1.05rem; }
        .au-crumbs a { color: #0a5bd3; text-decoration: none; }
        .au-crumbs span { color: #8a97a8; }
        .au-crumbs strong { color: #0a3d8f; }

        .au-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.1rem 2rem; align-items: start; }
        .au-col { display: flex; flex-direction: column; gap: 1.1rem; }
        .au-span2 { grid-column: span 2; }

        .tt-field label { display: block; font-weight: 700; color: #0a3d8f; margin-bottom: .4rem; }
        .tt-field .tt-input, .tt-field .tt-select { width: 100%; }
        .tt-field textarea.tt-input { resize: vertical; min-height: 90px; }

        .au-chips { display: flex; align-items: center; gap: .6rem; margin-top: .45rem; padding: .45rem .8rem; background: #f3f7fd; border: 1px solid #d3e0f2; border-radius: 8px; }
        .au-chip { background: none; border: 0; padding: 0; color: #0a5bd3; font-weight: 600; cursor: pointer; }
        .au-chip:hover { text-decoration: underline; }
        .au-sep { color: #8a97a8; }

        .au-pass { position: relative; }
        .au-pass .tt-input { padding-right: 2.8rem; }
        .au-eye { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: 0; color: #0a5bd3; font-size: 1.2rem; cursor: pointer; }
        .au-help { display: block; margin-top: .35rem; color: #5b6b7f; }
        .au-error { color: #b42318; }

        .au-actions { display: flex; justify-content: flex-end; gap: .75rem; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #e3ebf7; }
        .au-cancel { background: #fff; color: #0a5bd3; border: 1.5px solid #0a5bd3; text-decoration: none; }
        .au-cancel:hover { background: #eef4fd; color: #0a5bd3; }

        .au-alert { margin-bottom: 1rem; padding: .8rem 1rem; background: #fdecec; border: 1px solid #f5c2c2; border-radius: 8px; color: #8a1f1f; }
        .au-alert ul { margin: .4rem 0 0 1.1rem; padding: 0; }

        @media (max-width: 900px) {
            .au-grid { grid-template-columns: 1fr; }
            .au-span2 { grid-column: auto; }
        }
    </style>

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