@extends('layouts.app')

@section('title', 'New Queue Activity')

@section('content')
    <x-page-banner title="New Queue Activity" subtitle="Add a new bus queue activity record." />

    {{-- BREADCRUMB --}}
    <nav class="qa-crumbs">
        <a href="#">Reports</a>
        <span>/</span>
        <a href="{{ Route::has('reports.queue-activity.index') ? route('reports.queue-activity.index') : '#' }}">Queue Activity</a>
        <span>/</span>
        <strong>New Activity</strong>
    </nav>

    @if (session('success'))
        <div class="qa-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="qa-alert">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('reports.queue-activity.store') }}" method="POST" id="queueForm">
        @csrf

        <x-card title="Activity Information" icon="bi-megaphone">
            <div class="qa-grid">

                {{-- Plate Number --}}
                <div class="tt-field">
                    <label for="plate_no">Plate Number</label>
                    <div class="qa-input">
                        <i class="bi bi-bus-front"></i>
                        <select id="plate_no" name="plate_no" class="tt-select">
                            <option value="">Select vehicle</option>
                            @foreach ($vehicles as $v)
                                <option value="{{ $v['plate_no'] }}" data-capacity="{{ $v['capacity'] }}"
                                    @selected(old('plate_no') === $v['plate_no'])>{{ $v['plate_no'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Route --}}
                <div class="tt-field">
                    <label for="route">Route</label>
                    <div class="qa-input">
                        <i class="bi bi-geo-alt"></i>
                        <select id="route" name="route" class="tt-select">
                            <option value="">Select route</option>
                            @foreach ($routes as $r)
                                <option value="{{ $r }}" @selected(old('route') === $r)>{{ $r }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Activity Type --}}
                <div class="tt-field">
                    <label for="activity_type">Activity Type</label>
                    <div class="qa-input">
                        <i class="bi bi-list-ul"></i>
                        <select id="activity_type" name="activity_type" class="tt-select">
                            <option value="">Select activity</option>
                            @foreach ($activityTypes as $a)
                                <option value="{{ $a }}" @selected(old('activity_type') === $a)>{{ $a }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Date + Time --}}
                <div class="qa-row2">
                    <div class="tt-field">
                        <label for="date">Date</label>
                        <div class="qa-input">
                            <i class="bi bi-calendar-event"></i>
                            <input type="date" id="date" name="date" class="tt-input"
                                   value="{{ old('date', date('Y-m-d')) }}">
                        </div>
                    </div>
                    <div class="tt-field">
                        <label for="time">Time</label>
                        <div class="qa-input">
                            <i class="bi bi-clock"></i>
                            <input type="time" id="time" name="time" class="tt-input"
                                   value="{{ old('time', '09:00') }}">
                        </div>
                    </div>
                </div>

                {{-- Passenger Count --}}
                <div class="tt-field">
                    <label for="passenger_count">Passenger Count</label>
                    <div class="qa-input">
                        <i class="bi bi-people"></i>
                        <input type="number" min="0" id="passenger_count" name="passenger_count" class="tt-input"
                               placeholder="Enter passenger count" value="{{ old('passenger_count') }}">
                    </div>
                    <div class="qa-hint">
                        <i class="bi bi-info-circle-fill"></i>
                        <span id="qaHint">Passenger count must not exceed vehicle capacity.</span>
                    </div>
                </div>

                {{-- Queue Capacity + Status --}}
                <div>
                    <div class="tt-field">
                        <label for="queue_capacity">Queue Capacity</label>
                        <div class="qa-input">
                            <i class="bi bi-people"></i>
                            <input type="number" min="1" id="queue_capacity" name="queue_capacity" class="tt-input"
                                   placeholder="Enter maximum capacity" value="{{ old('queue_capacity') }}">
                        </div>
                    </div>

                    <div class="tt-field qa-mt">
                        <label for="status">Status</label>
                        <div class="qa-input">
                            <i class="bi bi-list-ul"></i>
                            <select id="status" name="status" class="tt-select">
                                <option value="">Select status</option>
                                @foreach ($statuses as $s)
                                    <option value="{{ $s }}" @selected(old('status') === $s)>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Remarks --}}
                <div class="tt-field">
                    <label for="remarks">Remarks</label>
                    <div class="qa-input qa-input--area">
                        <i class="bi bi-chat-square-text"></i>
                        <textarea id="remarks" name="remarks" rows="3" class="tt-input"
                                  placeholder="Enter additional details (optional)">{{ old('remarks') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="qa-actions">
                <a href="{{ Route::has('reports.queue-activity.index') ? route('reports.queue-activity.index') : route('reports.queue-activity.create') }}"
                   class="tt-btn qa-cancel">Cancel</a>
                <button type="submit" class="tt-btn tt-btn--primary">
                    <i class="bi bi-floppy"></i> Save Activity
                </button>
            </div>
        </x-card>
    </form>

    <style>
        .qa-crumbs { display: flex; gap: .5rem; align-items: center; margin: 1rem 0; font-size: 1.05rem; }
        .qa-crumbs a { color: #0a5bd3; text-decoration: none; }
        .qa-crumbs span { color: #8a97a8; }
        .qa-crumbs strong { color: #0a3d8f; }

        .qa-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.1rem 2rem; }
        .qa-row2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .qa-mt { margin-top: 1.1rem; }

        .tt-field label { display: block; font-weight: 700; color: #0a3d8f; margin-bottom: .4rem; }

        .qa-input { position: relative; }
        .qa-input > i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #0a5bd3; font-size: 1.15rem; pointer-events: none; }
        .qa-input .tt-input, .qa-input .tt-select { width: 100%; padding-left: 2.8rem; }
        .qa-input--area > i { top: 18px; transform: none; }
        .qa-input--area textarea { resize: vertical; min-height: 90px; }

        .qa-hint { display: flex; align-items: center; gap: .5rem; margin-top: .5rem; color: #0a3d8f; font-size: .95rem; }
        .qa-hint i { color: #0a5bd3; }
        .qa-hint.is-error, .qa-hint.is-error i { color: #b42318; }

        .qa-actions { display: flex; justify-content: flex-end; gap: .75rem; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #e3ebf7; }
        .qa-cancel { background: #fff; color: #0a5bd3; border: 1.5px solid #0a5bd3; text-decoration: none; }
        .qa-cancel:hover { background: #eef4fd; color: #0a5bd3; }

        .qa-alert { margin-bottom: 1rem; padding: .8rem 1rem; background: #fdecec; border: 1px solid #f5c2c2; border-radius: 8px; color: #8a1f1f; }
        .qa-alert ul { margin: .4rem 0 0 1.1rem; padding: 0; }
        .qa-success { margin-bottom: 1rem; padding: .8rem 1rem; background: #d7f5e3; border: 1px solid #a8e3c2; border-radius: 8px; color: #1a7f4b; }

        @media (max-width: 900px) {
            .qa-grid, .qa-row2 { grid-template-columns: 1fr; }
        }
    </style>

    <script>
        (function () {
            const vehicle  = document.getElementById('plate_no');
            const capacity = document.getElementById('queue_capacity');
            const count    = document.getElementById('passenger_count');
            const hint     = document.getElementById('qaHint');
            const hintBox  = hint.parentElement;
            const defaultText = hint.textContent;

            // Auto-fill capacity when a vehicle is picked
            vehicle.addEventListener('change', () => {
                const opt = vehicle.options[vehicle.selectedIndex];
                if (opt && opt.dataset.capacity) {
                    capacity.value = opt.dataset.capacity;
                }
                check();
            });

            // Live check: passenger count must not exceed capacity
            function check() {
                const c = parseInt(capacity.value, 10);
                const p = parseInt(count.value, 10);

                if (!isNaN(c) && !isNaN(p) && p > c) {
                    hint.textContent = 'Passenger count (' + p + ') exceeds capacity (' + c + ').';
                    hintBox.classList.add('is-error');
                } else {
                    hint.textContent = defaultText;
                    hintBox.classList.remove('is-error');
                }
            }

            count.addEventListener('input', check);
            capacity.addEventListener('input', check);

            document.getElementById('queueForm').addEventListener('submit', e => {
                if (hintBox.classList.contains('is-error')) {
                    e.preventDefault();
                    alert('Passenger count must not exceed vehicle capacity.');
                }
            });

            check();
        })();
    </script>
@endsection