@extends('layouts.app')

@section('title', 'Add Terminal Fee')

@section('content')
    <x-page-banner title="Add Terminal Fee" subtitle="Create a new terminal fee for the terminal system." />

    @if ($errors->any())
        <div class="tf-alert">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('finance.store') }}" method="POST">
        @csrf

        {{-- TERMINAL FEE INFORMATION --}}
        <x-card title="Terminal Fee Information" icon="bi-wallet2">
            <div class="tf-fields">

                <div class="tt-field">
                    <label for="fee_name">Fee Name</label>
                    <input type="text" id="fee_name" name="fee_name" class="tt-input"
                           placeholder="Enter fee name" value="{{ old('fee_name') }}" required>
                </div>

                <div class="tt-field">
                    <label for="fee_type">Fee Type</label>
                    <select id="fee_type" name="fee_type" class="tt-select" required>
                        <option value="">Select fee type</option>
                        @foreach ($feeTypes as $type)
                            <option value="{{ $type }}" @selected(old('fee_type') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tt-field">
                    <label for="amount">Amount</label>
                    <div class="tf-money">
                        <span>₱</span>
                        <input type="number" id="amount" name="amount" class="tt-input"
                               step="0.01" min="0" placeholder="Enter amount" value="{{ old('amount') }}" required>
                    </div>
                </div>

                <div class="tt-field">
                    <label for="effective_date">Effective Date</label>
                    <input type="date" id="effective_date" name="effective_date" class="tt-input"
                           value="{{ old('effective_date', date('Y-m-d')) }}" required>
                </div>

                <div class="tt-field tf-full">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="tt-input" rows="3"
                              placeholder="Enter description (optional)...">{{ old('description') }}</textarea>
                </div>
            </div>
        </x-card>

        <div class="tf-gap"></div>

        {{-- ADDITIONAL INFORMATION --}}
        <x-card title="Additional Information" icon="bi-info-circle-fill">
            <div class="tf-info">
                <i class="bi bi-info-circle-fill"></i>
                Make sure to enter correct details before saving the terminal fee.
            </div>
        </x-card>

        <div class="tf-actions">
            <a href="{{ route('finance.index') }}" class="tt-btn tf-cancel">
                <i class="bi bi-x-lg"></i> Cancel
            </a>
            <button type="submit" class="tt-btn tt-btn--primary">
                <i class="bi bi-save"></i> Save Fee
            </button>
        </div>
    </form>

    <style>
        .tf-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem 1.5rem; }
        .tf-full { grid-column: 1 / -1; }
        .tf-gap { height: 1.25rem; }
        .tf-money { display: flex; }
        .tf-money span { display: flex; align-items: center; padding: 0 .9rem; background: #e8f0fb; border: 1px solid #d3e0f2; border-right: 0; border-radius: 8px 0 0 8px; color: #0a3d8f; font-weight: 700; }
        .tf-money .tt-input { border-radius: 0 8px 8px 0; flex: 1; }
        .tf-info { display: flex; align-items: center; gap: .7rem; padding: .85rem 1rem; background: #dfeafb; border: 1px solid #c9dbf4; border-radius: 8px; color: #0a3d8f; font-weight: 500; }
        .tf-info i { font-size: 1.3rem; color: #0a5bd3; }
        .tf-actions { display: flex; justify-content: flex-end; gap: .75rem; margin-top: 1.25rem; }
        .tf-cancel { background: #fff; color: #0a5bd3; border: 1.5px solid #0a5bd3; text-decoration: none; }
        .tf-cancel:hover { background: #eef4fd; color: #0a5bd3; }
        .tf-alert { margin-bottom: 1rem; padding: .8rem 1rem; background: #fdecec; border: 1px solid #f5c2c2; border-radius: 8px; color: #8a1f1f; }
        .tf-alert ul { margin: .4rem 0 0 1.1rem; padding: 0; }
        @media (max-width: 900px) {
            .tf-fields { grid-template-columns: 1fr; }
        }
    </style>
@endsection