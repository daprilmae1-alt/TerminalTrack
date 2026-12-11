@extends('layouts.user')
@section('title', 'Claim Item')

@section('content')
    <x-page-banner title="Claim Item" subtitle="Provide your details so the terminal can verify your claim." />

    <x-card title="{{ $item->item }} ({{ $item->reference_no }})" icon="bi-briefcase">
        <form method="POST" action="{{ route('user.lost-found.claim', $item) }}">
            @csrf
            <div class="tt-field">
                <label for="claimant_name">Full name of claimant</label>
                <input type="text" id="claimant_name" name="claimant_name" class="tt-input"
                       value="{{ old('claimant_name', auth()->user()->name) }}" required>
                @error('claimant_name')<small style="color:#ef4444">{{ $message }}</small>@enderror
            </div>
            <div class="tt-field" style="margin-top:12px">
                <label for="claimant_contact">Contact number</label>
                <input type="text" id="claimant_contact" name="claimant_contact" class="tt-input"
                       value="{{ old('claimant_contact', auth()->user()->phone) }}" required>
                @error('claimant_contact')<small style="color:#ef4444">{{ $message }}</small>@enderror
            </div>
            <div style="margin-top:16px;display:flex;gap:8px">
                <a href="{{ route('user.lost-found.index') }}" class="tt-btn">Cancel</a>
                <button type="submit" class="tt-btn tt-btn--primary">Submit Claim</button>
            </div>
        </form>
    </x-card>
@endsection