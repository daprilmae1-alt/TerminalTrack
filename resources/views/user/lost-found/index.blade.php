@extends('layouts.user')
@section('title', 'Lost & Found')

@section('content')
    <x-page-banner title="Lost & Found" subtitle="Report or claim lost items. We're here to help you find what you've lost." />

    <div class="pp-stats">
        <x-pp.stat label="My Reports"     :value="$stats['total']"     icon="bi-briefcase"            color="blue" />
        <x-pp.stat label="Found Items"    :value="$stats['found']"     icon="bi-check-circle"         color="green" />
        <x-pp.stat label="Pending Claims" :value="$stats['pending']"   icon="bi-clock"                color="purple" />
        <x-pp.stat label="Unclaimed (7+ days)" :value="$stats['unclaimed']" icon="bi-x-circle"        color="red" />
    </div>

    <x-card title="Lost & Found Items" icon="bi-briefcase">
        <x-slot:actions><a href="{{ route('user.lost-found.create') }}" class="tt-btn tt-btn--primary"><i class="bi bi-plus-lg"></i> Report Lost Item</a></x-slot:actions>
        <div class="tt-table-wrap"><table class="tt-table">
            <thead><tr><th>Item</th><th>Category</th><th>Location</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
            @forelse ($items as $i)
                <tr>
                    <td>{{ $i->item }}</td><td>{{ $i->category ?? '—' }}</td><td>{{ $i->location ?? '—' }}</td>
                    <td>{{ \Carbon\Carbon::parse($i->found_on ?? $i->created_at)->format('M j, Y') }}</td>
                    <td><x-status-badge :status="ucfirst($i->status)" /></td>
                    <td>
                        @if ($i->status === 'found' && empty($i->claimant_name))
                            <a href="{{ route('user.lost-found.claim.form', $i) }}" class="tt-btn tt-btn--primary">
                                <i class="bi bi-hand-index"></i> Claim
                            </a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="tt-empty">Nothing to show.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </x-card>

    <div class="pp-grid pp-grid--even">
        <x-card title="Item Categories" icon="bi-pie-chart"><x-pp.donut :data="$byCategory" label="Total Items" /></x-card>
        <x-card title="Quick Actions" icon="bi-link-45deg">
            <x-pp.quick :items="[
                ['Report Lost Item', route('user.lost-found.create'),                    'bi-briefcase',   'blue'],
                ['View Found Items', route('user.lost-found.index', ['filter'=>'found']),'bi-check-circle','green'],
                ['View My Reports',  route('user.lost-found.index', ['filter'=>'mine']), 'bi-chat-left-text','purple'],
                ['All Items',        route('user.lost-found.index'),                     'bi-list-ul',     'red'],
            ]" />
        </x-card>
    </div>
@endsection