@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
    <x-page-banner title="Edit User" subtitle="Update user account information." />

    @if ($errors->any())
        <div style="margin-bottom:1rem;padding:.8rem 1rem;background:#fdecec;border:1px solid #f5c2c2;border-radius:8px;color:#8a1f1f;">
            <strong>Please fix the following:</strong>
            <ul style="margin:.4rem 0 0 1.1rem;padding:0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.update', $user['id']) }}" method="POST">
        @csrf
        @method('PUT')

        <x-card title="User Information" icon="bi-people">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.1rem 2rem;">

                <div class="tt-field">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" class="tt-input" style="width:100%" value="{{ old('name', $user['name']) }}">
                </div>

                <div class="tt-field">
                    <label for="position">Position</label>
                    <select id="position" name="position" class="tt-select" style="width:100%">
                        @foreach ($positions as $p)
                            <option value="{{ $p }}" @selected(old('position', $user['position']) === $p)>{{ $p }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="tt-input" style="width:100%" value="{{ old('email', $user['email']) }}">
                </div>

                <div class="tt-field">
                    <label for="status">Account Status</label>
                    <select id="status" name="status" class="tt-select" style="width:100%">
                        @foreach ($statuses as $s)
                            <option value="{{ $s }}" @selected(old('status', $user['status']) === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label for="contact">Contact Number</label>
                    <input type="text" id="contact" name="contact" class="tt-input" style="width:100%" value="{{ old('contact', $user['contact']) }}">
                </div>

                <div class="tt-field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="tt-input" style="width:100%" value="{{ old('username', $user['username']) }}">
                </div>

                <div class="tt-field" style="grid-column:span 2;">
                    <label for="address">Address (optional)</label>
                    <textarea id="address" name="address" rows="3" class="tt-input" style="width:100%">{{ old('address', $user['address']) }}</textarea>
                </div>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:.75rem;margin-top:1.5rem;">
                <a href="{{ route('users.show', $user['id']) }}" class="tt-btn" style="background:#fff;color:#0a5bd3;border:1.5px solid #0a5bd3;text-decoration:none;">Cancel</a>
                <button type="submit" class="tt-btn tt-btn--primary"><i class="bi bi-floppy"></i> Save Changes</button>
            </div>
        </x-card>
    </form>
@endsection