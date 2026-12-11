@extends('layouts.app')

@section('title', 'Settings')

@php
    // Optional: pass $settings (array or model) from the controller. Falls back to defaults.
    $s = fn ($key, $default = '') => old($key, data_get($settings ?? [], $key, $default));
    $on = fn ($key, $default = false) => (bool) old($key, data_get($settings ?? [], $key, $default));
@endphp

@section('content')
    <x-page-banner title="Settings" subtitle="Configure the terminal and your account preferences." />

    @if (session('success'))
        <div class="tt-alert">{{ session('success') }}</div>
    @endif

    {{-- Jump links --}}
    <nav class="tt-jump" aria-label="Jump to section">
        <span class="tt-jump__label">Jump to</span>
        <a href="#terminal-profile">Terminal Profile</a>
        <a href="#operations">Operations</a>
        <a href="#notifications">Notifications</a>
        <a href="#security">Security</a>
    </nav>

    <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="tt-set-grid">

            {{-- ============ LEFT COLUMN ============ --}}
            <div class="tt-set-col">

                {{-- Terminal Profile --}}
                <section class="tt-card tt-set-card" id="terminal-profile">
                    <div class="tt-set-head">
                        <span class="tt-set-head__icon"><i class="bi bi-buildings"></i></span>
                        <div>
                            <h3>Terminal Profile</h3>
                            <p>Basic details shown on tickets and announcements.</p>
                        </div>
                    </div>

                    <div class="tt-set-body">
                        <div class="tt-logo-row">
                            <label class="tt-logo-drop" for="logo" id="logoPreview">
                                <i class="bi bi-image"></i>
                            </label>
                            <div>
                                <label for="logo" class="tt-btn tt-btn--outline-blue tt-btn--sm">
                                    <i class="bi bi-upload"></i> Upload logo
                                </label>
                                <input type="file" id="logo" name="logo" accept=".png,.svg,image/png,image/svg+xml" hidden>
                                <div class="tt-hint tt-hint--warn">PNG or SVG, up to 2 MB.</div>
                                @error('logo') <div class="tt-error">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="tt-set-fields">
                            <div class="tt-field">
                                <label for="terminal_name">Terminal name</label>
                                <input type="text" id="terminal_name" name="terminal_name"
                                       class="tt-input @error('terminal_name') is-invalid @enderror"
                                       value="{{ $s('terminal_name', 'TerminalTrack Central Terminal') }}">
                                @error('terminal_name') <div class="tt-error">{{ $message }}</div> @enderror
                            </div>

                            <div class="tt-field">
                                <label for="terminal_code">Terminal code</label>
                                <input type="text" id="terminal_code" name="terminal_code"
                                       class="tt-input @error('terminal_code') is-invalid @enderror"
                                       placeholder="e.g. TT-001" value="{{ $s('terminal_code') }}">
                                @error('terminal_code') <div class="tt-error">{{ $message }}</div> @enderror
                            </div>

                            <div class="tt-field">
                                <label for="contact_number">Contact number</label>
                                <input type="text" id="contact_number" name="contact_number"
                                       class="tt-input @error('contact_number') is-invalid @enderror"
                                       placeholder="+63 9XX XXX XXXX" value="{{ $s('contact_number') }}">
                                @error('contact_number') <div class="tt-error">{{ $message }}</div> @enderror
                            </div>

                            <div class="tt-field">
                                <label for="contact_email">Contact email</label>
                                <input type="email" id="contact_email" name="contact_email"
                                       class="tt-input @error('contact_email') is-invalid @enderror"
                                       placeholder="terminal@example.com" value="{{ $s('contact_email') }}">
                                @error('contact_email') <div class="tt-error">{{ $message }}</div> @enderror
                            </div>

                            <div class="tt-field tt-span-full">
                                <label for="terminal_address">Terminal address</label>
                                <textarea id="terminal_address" name="terminal_address" rows="3"
                                          class="tt-textarea @error('terminal_address') is-invalid @enderror"
                                          placeholder="Street, barangay, city, province">{{ $s('terminal_address') }}</textarea>
                                @error('terminal_address') <div class="tt-error">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Operations --}}
                <section class="tt-card tt-set-card" id="operations">
                    <div class="tt-set-head">
                        <span class="tt-set-head__icon"><i class="bi bi-clock"></i></span>
                        <div>
                            <h3>Operations</h3>
                            <p>Hours, fees and boarding rules for daily trips.</p>
                        </div>
                    </div>

                    <div class="tt-set-body">
                        <div class="tt-set-fields">
                            <div class="tt-field">
                                <label for="opening_time">Opening time</label>
                                <input type="time" id="opening_time" name="opening_time"
                                       class="tt-input @error('opening_time') is-invalid @enderror"
                                       value="{{ $s('opening_time', '04:00') }}">
                                @error('opening_time') <div class="tt-error">{{ $message }}</div> @enderror
                            </div>

                            <div class="tt-field">
                                <label for="closing_time">Closing time</label>
                                <input type="time" id="closing_time" name="closing_time"
                                       class="tt-input @error('closing_time') is-invalid @enderror"
                                       value="{{ $s('closing_time', '22:00') }}">
                                @error('closing_time') <div class="tt-error">{{ $message }}</div> @enderror
                            </div>

                            <div class="tt-field">
                                <label for="terminal_fee">Terminal fee per trip (₱)</label>
                                <input type="number" step="0.01" min="0" id="terminal_fee" name="terminal_fee"
                                       class="tt-input @error('terminal_fee') is-invalid @enderror"
                                       placeholder="0.00" value="{{ $s('terminal_fee') }}">
                                @error('terminal_fee') <div class="tt-error">{{ $message }}</div> @enderror
                            </div>

                            <div class="tt-field">
                                <label for="boarding_window">Boarding window (minutes)</label>
                                <input type="number" min="0" id="boarding_window" name="boarding_window"
                                       class="tt-input @error('boarding_window') is-invalid @enderror"
                                       value="{{ $s('boarding_window', 15) }}">
                                <div class="tt-hint tt-hint--ok">How long before departure boarding opens.</div>
                                @error('boarding_window') <div class="tt-error">{{ $message }}</div> @enderror
                            </div>

                            <div class="tt-field">
                                <label for="timezone">Time zone</label>
                                <select id="timezone" name="timezone" class="tt-select">
                                    @foreach (['Asia/Manila' => 'Asia/Manila (UTC+08:00)', 'Asia/Singapore' => 'Asia/Singapore (UTC+08:00)', 'Asia/Tokyo' => 'Asia/Tokyo (UTC+09:00)', 'UTC' => 'UTC (UTC+00:00)'] as $val => $label)
                                        <option value="{{ $val }}" @selected($s('timezone', 'Asia/Manila') === $val)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="tt-field">
                                <label for="date_format">Date format</label>
                                <select id="date_format" name="date_format" class="tt-select">
                                    @foreach (['M j, Y' => now()->format('M j, Y'), 'd/m/Y' => now()->format('d/m/Y'), 'm/d/Y' => now()->format('m/d/Y'), 'Y-m-d' => now()->format('Y-m-d')] as $val => $label)
                                        <option value="{{ $val }}" @selected($s('date_format', 'M j, Y') === $val)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            {{-- ============ RIGHT COLUMN ============ --}}
            <div class="tt-set-col">

                {{-- Notifications --}}
                <section class="tt-card tt-set-card" id="notifications">
                    <div class="tt-set-head">
                        <span class="tt-set-head__icon"><i class="bi bi-bell"></i></span>
                        <div>
                            <h3>Notifications</h3>
                            <p>Choose which alerts reach your account.</p>
                        </div>
                    </div>

                    <div class="tt-set-body tt-set-body--flush">
                        @php
                            $toggles = [
                                ['notify_departure',  'Departure alerts',        'Notify me when a trip is delayed or cancelled.', true],
                                ['notify_lost_found', 'Lost and found reports',  'Notify me when a passenger files or claims an item.', true],
                                ['notify_daily_sales','Daily ticket sales summary','Email a summary of ticket sales every evening.', true],
                                ['notify_low_seats',  'Low seat availability',   'Warn me when a trip is almost full.', false],
                                ['notify_weekly',     'Weekly performance report','Email a weekly overview of trips and revenue.', false],
                            ];
                        @endphp

                        @foreach ($toggles as [$name, $title, $desc, $default])
                            <div class="tt-toggle-row">
                                <div>
                                    <strong>{{ $title }}</strong>
                                    <small>{{ $desc }}</small>
                                </div>
                                <label class="tt-switch">
                                    <input type="hidden" name="{{ $name }}" value="0">
                                    <input type="checkbox" name="{{ $name }}" value="1" @checked($on($name, $default))>
                                    <span class="tt-switch__slider"></span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- Security --}}
                <section class="tt-card tt-set-card" id="security">
                    <div class="tt-set-head">
                        <span class="tt-set-head__icon"><i class="bi bi-shield-check"></i></span>
                        <div>
                            <h3>Security</h3>
                            <p>Password and sign-in protection for your account.</p>
                        </div>
                    </div>

                    <div class="tt-set-body">
                        <div class="tt-set-fields">
                            <div class="tt-field tt-span-full">
                                <label for="current_password">Current password</label>
                                <input type="password" id="current_password" name="current_password"
                                       class="tt-input @error('current_password') is-invalid @enderror"
                                       autocomplete="current-password">
                                @error('current_password') <div class="tt-error">{{ $message }}</div> @enderror
                            </div>

                            <div class="tt-field">
                                <label for="password">New password</label>
                                <input type="password" id="password" name="password"
                                       class="tt-input @error('password') is-invalid @enderror"
                                       autocomplete="new-password">
                                @error('password') <div class="tt-error">{{ $message }}</div> @enderror
                            </div>

                            <div class="tt-field">
                                <label for="password_confirmation">Confirm new password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                       class="tt-input" autocomplete="new-password">
                            </div>

                            <div class="tt-hint tt-span-full" style="margin-top:-6px">
                                Use at least 8 characters with a mix of letters and numbers.
                            </div>
                        </div>

                        <div class="tt-toggle-row tt-toggle-row--divided">
                            <div>
                                <strong>Two-factor authentication</strong>
                                <small>Ask for a one-time code each time you sign in.</small>
                            </div>
                            <label class="tt-switch">
                                <input type="hidden" name="two_factor" value="0">
                                <input type="checkbox" name="two_factor" value="1" @checked($on('two_factor'))>
                                <span class="tt-switch__slider"></span>
                            </label>
                        </div>

                        <div class="tt-field" style="margin-top:12px">
                            <label for="session_timeout">Sign out after inactivity</label>
                            <select id="session_timeout" name="session_timeout" class="tt-select">
                                @foreach ([15 => '15 minutes', 30 => '30 minutes', 60 => '1 hour', 120 => '2 hours'] as $val => $label)
                                    <option value="{{ $val }}" @selected((int) $s('session_timeout', 30) === $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        {{-- Footer actions --}}
        <div class="tt-set-footer">
            <a href="{{ url()->previous() }}" class="tt-btn tt-btn--ghost">Cancel</a>
            <button type="submit" class="tt-btn tt-btn--primary">
                <i class="bi bi-check2"></i> Save changes
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    // Live preview for the logo upload box
    document.getElementById('logo')?.addEventListener('change', function () {
        const file = this.files[0];
        const box = document.getElementById('logoPreview');
        if (!file || !box) return;
        const url = URL.createObjectURL(file);
        box.innerHTML = '<img src="' + url + '" alt="Logo preview">';
    });
</script>
@endpush