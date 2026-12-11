@extends('layouts.app')

@section('title', 'Add Company')

@section('content')
    <x-page-banner title="Add Company" subtitle="Register a company and create its login account." />

    <x-card title="Company Details" icon="bi-building">
        <x-slot:actions>
            <a href="{{ route('admin.companies.index') }}" class="tt-btn"><i class="bi bi-arrow-left"></i> Back to list</a>
        </x-slot:actions>

        <form method="POST" action="{{ route('admin.companies.store') }}">
            @csrf
            @include('admin.companies._form')

            <div style="margin-top:1rem;display:flex;gap:.5rem;">
                <button type="submit" class="tt-btn tt-btn--primary"><i class="bi bi-check-lg"></i> Save Company</button>
                <a href="{{ route('admin.companies.index') }}" class="tt-btn">Cancel</a>
            </div>
        </form>
    </x-card>
@endsection