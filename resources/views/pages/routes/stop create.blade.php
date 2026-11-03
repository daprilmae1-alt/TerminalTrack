{{-- Change 'layouts.app' to the layout your other pages (e.g. stops.blade.php) extend --}}
@extends('layouts.app')

@section('title', 'Add Terminal')

@section('content')

    {{-- Banner (same component as the other pages, so the bus image shows) --}}
    <x-page-banner title="Add Terminal" subtitle="Register a new bus stop or terminal." image="terminal.jpg" />

    {{-- Form card --}}
    <div class="tt-card">
        <div class="tt-card__head">
            <i class="bi bi-geo-alt"></i>
            <h3>Terminal Information</h3>
        </div>

        {{-- Store route: routes.stops.store (POST /admin/routes/stops-terminals) --}}
        <form method="POST" action="{{ route('routes.stops.store') }}">
            @csrf

            <div class="tt-form-grid tt-form-grid--2">

                {{-- Terminal Name --}}
                <div class="tt-field">
                    <label for="name">Terminal Name</label>
                    <input type="text" id="name" name="name"
                           class="tt-input @error('name') is-invalid @enderror"
                           placeholder="Enter terminal name" value="{{ old('name') }}" required>
                    @error('name') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Location --}}
                <div class="tt-field">
                    <label for="location">Location</label>
                    <select id="location" name="location"
                            class="tt-select @error('location') is-invalid @enderror" required>
                        <option value="" disabled {{ old('location') ? '' : 'selected' }}>Select location</option>
                        @foreach ($places as $loc)
                            <option value="{{ $loc }}" {{ old('location') === $loc ? 'selected' : '' }}>{{ $loc }}</option>
                        @endforeach
                    </select>
                    @error('location') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Capacity --}}
                <div class="tt-field">
                    <label for="capacity">Capacity</label>
                    <div class="tt-input-group">
                        <input type="number" min="1" id="capacity" name="capacity"
                               class="tt-input @error('capacity') is-invalid @enderror"
                               placeholder="Enter bus capacity" value="{{ old('capacity') }}" required>
                        <span class="tt-input-group__addon">buses</span>
                    </div>
                    @error('capacity') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Status --}}
                @php $statusValue = old('status', 'Active'); @endphp
                <div class="tt-field">
                    <label for="status">Status</label>
                    <select id="status" name="status"
                            class="tt-select tt-select--status {{ $statusValue === 'Active' ? 'is-active' : 'is-inactive' }}">
                        <option value="Active" {{ $statusValue === 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ $statusValue === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Address --}}
                <div class="tt-field span-full">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address"
                           class="tt-input @error('address') is-invalid @enderror"
                           placeholder="Enter terminal address" value="{{ old('address') }}">
                    @error('address') <span class="tt-error">{{ $message }}</span> @enderror
                </div>

                {{-- Contact Number --}}
                <div class="tt-field span-full">
                    <label for="contact">Contact Number</label>
                    <input type="tel" id="contact" name="contact"
                           class="tt-input @error('contact') is-invalid @enderror"
                           placeholder="Enter contact number" value="{{ old('contact') }}">
                    @error('contact') <span class="tt-error">{{ $message }}</span> @enderror
                </div>
            </div>

            {{-- Buttons: Cancel (left) | Save (right) --}}
            <div class="tt-form-actions tt-form-actions--split">
                <a href="{{ route('routes.stops') }}" class="tt-btn tt-btn--ghost">Cancel</a>
                <button type="submit" class="tt-btn tt-btn--primary">
                    <i class="bi bi-save"></i> Save Terminal
                </button>
            </div>
        </form>
    </div>

@endsection

@push('scripts')
<script>
    // Keep the sidebar "Routes" group open and highlight "Stops / Terminals" on this page
    (function () {
        const link = document.querySelector('.tt-sub a[href$="/admin/routes/stops-terminals"]');
        if (!link) return;
        const item  = link.closest('li');
        const group = item.parentElement.closest('li');
        item.classList.add('is-active');
        if (group) group.classList.add('is-open');
    })();

    // Turn the Status select green (Active) / orange (Inactive)
    const statusSelect = document.getElementById('status');
    statusSelect.addEventListener('change', () => {
        const active = statusSelect.value === 'Active';
        statusSelect.classList.toggle('is-active', active);
        statusSelect.classList.toggle('is-inactive', !active);
    });
</script>
@endpush