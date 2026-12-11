@extends('layouts.app')

@section('title', 'Companies')

@section('content')
    <x-page-banner title="Companies" subtitle="Manage the bus and van companies registered in the terminal." />

    @if (session('success'))
        <div style="margin-bottom:1rem;padding:.8rem 1rem;background:#d7f5e3;border:1px solid #a8e3c2;border-radius:8px;color:#1a7f4b;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div style="margin-bottom:1rem;padding:.8rem 1rem;background:#fde2e1;border:1px solid #f5b5b2;border-radius:8px;color:#b3261e;">
            {{ session('error') }}
        </div>
    @endif

    @if (session('temp_password'))
        <div style="margin-bottom:1rem;padding:.8rem 1rem;background:#e0edff;border:1px solid #b9d3fb;border-radius:8px;color:#0b3b8c;">
            Temporary password: <strong>{{ session('temp_password') }}</strong><br>
            I-copy ug ihatag sa company karon. Dili na ni makita kung i-refresh.
        </div>
    @endif

    <x-filter-bar>
        <div class="tt-field">
            <label for="search">Search company name, contact person, or email</label>
            <input type="text" id="search" name="search" class="tt-input" placeholder="Enter keyword" value="{{ request('search') }}">
        </div>
        <div class="tt-field">
            <label for="status">Status</label>
            <select id="status" name="status" class="tt-select">
                <option value="">All Status</option>
                @foreach (\App\Models\Company::STATUSES as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
    </x-filter-bar>

    <x-card title="Companies" icon="bi-building">
        <x-slot:actions>
            <a href="{{ route('admin.companies.create') }}" class="tt-btn tt-btn--primary"><i class="bi bi-plus-lg"></i> Add Company</a>
        </x-slot:actions>

        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr><th>#</th><th>Company</th><th>Contact Person</th><th>Contact No.</th><th>Email</th><th>Vehicles</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($companies as $company)
                        <tr>
                            <td class="tt-num">{{ $companies->firstItem() + $loop->index }}</td>
                            <td>{{ $company->name }}</td>
                            <td>{{ $company->contact_person }}</td>
                            <td>{{ $company->contact_number }}</td>
                            <td>{{ $company->user?->email }}</td>
                            <td>{{ $company->vehicles_count ?? '—' }}</td>
                            <td><x-status-badge :status="ucfirst($company->status)" /></td>
                            <td>
                                <div style="display:flex;flex-wrap:wrap;gap:.4rem;align-items:center;">
                                    <x-row-actions :view="false" :edit="route('admin.companies.edit', $company)" />

                                    @if ($company->status !== 'active')
                                        <form method="POST" action="{{ route('admin.companies.status', $company) }}" style="margin:0;">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="active">
                                            <button type="submit" class="tt-btn tt-btn--primary" style="padding:.35rem .7rem;font-size:.8rem;">
                                                {{ $company->status === 'pending' ? 'Approve' : 'Activate' }}
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.companies.status', $company) }}" style="margin:0;"
                                              onsubmit="return confirm('Suspend {{ addslashes($company->name) }}? Dili na sila maka-login.')">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="suspended">
                                            <button type="submit" class="tt-btn" style="padding:.35rem .7rem;font-size:.8rem;">Suspend</button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('admin.companies.reset-password', $company) }}" style="margin:0;"
                                          onsubmit="return confirm('I-reset ang password sa {{ addslashes($company->name) }}?')">
                                        @csrf
                                        <button type="submit" class="tt-btn" style="padding:.35rem .7rem;font-size:.8rem;">Reset Password</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="tt-empty">No companies found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pager :from="$companies->firstItem() ?? 0" :to="$companies->lastItem() ?? 0" :total="$companies->total()" label="companies" />

        @if ($companies->hasPages())
            <div style="margin-top:1rem;">{{ $companies->links() }}</div>
        @endif
    </x-card>
@endsection