@extends('layouts.app')

@section('title', 'Edit Finance Fee')

@section('content')
    {{-- BREADCRUMB --}}
    <nav class="ff-crumbs">
        <i class="bi bi-house-door"></i>
        <a href="{{ route('finance.index') }}">Finance</a>
        <span>/</span>
        <a href="{{ route('finance.index') }}">Finance Fees</a>
        <span>/</span>
        <strong>Edit Fee</strong>
    </nav>

    <x-page-banner title="Edit Finance Fee" subtitle="Update terminal fee information." />

    @if ($errors->any())
        <div class="ff-alert">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('finance.update', $fee['id']) }}" method="POST">
        @csrf
        @method('PUT')

        <x-card title="Fee Information" icon="bi-currency-dollar">
            <div class="ff-grid">

                <div class="tt-field">
                    <label for="fee_name">Fee Name <span class="ff-req">*</span></label>
                    <input type="text" id="fee_name" name="fee_name" class="tt-input"
                           value="{{ old('fee_name', $fee['name']) }}">
                </div>

                <div class="tt-field">
                    <label for="fee_type">Fee Type <span class="ff-req">*</span></label>
                    <select id="fee_type" name="fee_type" class="tt-select">
                        <option value="">Select fee type</option>
                        @foreach ($feeTypes as $t)
                            <option value="{{ $t }}" @selected(old('fee_type', $fee['type']) === $t)>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label for="amount">Amount <span class="ff-req">*</span></label>
                    <div class="ff-money">
                        <span class="ff-peso">₱</span>
                        <input type="number" min="0" step="0.01" id="amount" name="amount" class="tt-input"
                               value="{{ old('amount', number_format($fee['amount'], 2, '.', '')) }}">
                    </div>
                </div>

                <div class="tt-field">
                    <label for="effective_date">Effective Date <span class="ff-req">*</span></label>
                    <input type="date" id="effective_date" name="effective_date" class="tt-input"
                           value="{{ old('effective_date', $fee['effective']) }}">
                </div>

                <div class="tt-field">
                    <label for="status">Status <span class="ff-req">*</span></label>
                    <select id="status" name="status" class="tt-select">
                        @foreach ($statuses as $s)
                            <option value="{{ $s }}" @selected(old('status', $fee['status']) === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <div></div>

                <div class="tt-field ff-span2">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" rows="3" class="tt-input"
                              placeholder="Enter notes (optional)">{{ old('notes', $fee['notes']) }}</textarea>
                </div>
            </div>

            <div class="ff-actions">
                <a href="{{ route('finance.index') }}" class="tt-btn ff-cancel">
                    <i class="bi bi-arrow-left"></i> Cancel
                </a>
                <button type="submit" class="tt-btn tt-btn--primary">
                    <i class="bi bi-floppy"></i> Save Changes
                </button>
            </div>
        </x-card>
    </form>

    <style>
        .ff-crumbs { display: flex; gap: .5rem; align-items: center; margin: 0 0 1rem; font-size: 1.05rem; }
        .ff-crumbs i { color: #0a5bd3; }
        .ff-crumbs a { color: #0a5bd3; text-decoration: none; }
        .ff-crumbs span { color: #8a97a8; }
        .ff-crumbs strong { color: #0a3d8f; }

        .ff-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.1rem 2rem; }
        .ff-span2 { grid-column: span 2; }

        .tt-field label { display: block; font-weight: 700; color: #0a3d8f; margin-bottom: .4rem; }
        .tt-field .tt-input, .tt-field .tt-select { width: 100%; }
        .tt-field textarea.tt-input { resize: vertical; min-height: 90px; }
        .ff-req { color: #d92d20; }

        .ff-money { position: relative; }
        .ff-peso { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); font-weight: 600; color: #1f2d3d; pointer-events: none; z-index: 1; }
        .ff-money .tt-input { padding-left: 2.2rem; }

        .ff-actions { display: flex; justify-content: flex-end; gap: .75rem; margin-top: 1.5rem; }
        .ff-cancel { background: #fff; color: #0a5bd3; border: 1.5px solid #0a5bd3; text-decoration: none; display: inline-flex; align-items: center; gap: .4rem; }
        .ff-cancel:hover { background: #eef4fd; color: #0a5bd3; }

        .ff-alert { margin-bottom: 1rem; padding: .8rem 1rem; background: #fdecec; border: 1px solid #f5c2c2; border-radius: 8px; color: #8a1f1f; }
        .ff-alert ul { margin: .4rem 0 0 1.1rem; padding: 0; }

        @media (max-width: 900px) {
            .ff-grid { grid-template-columns: 1fr; }
            .ff-span2 { grid-column: auto; }
        }
    </style>
@endsection