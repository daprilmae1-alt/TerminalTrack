@extends('layouts.app')

@section('title', 'Queue Activity')

@section('content')
    <x-page-banner title="Queue Activity" subtitle="Monitor bus queue activity records." />

    @if (session('success'))
        <div class="ql-success">{{ session('success') }}</div>
    @endif

    <x-card title="Queue Activity Records" icon="bi-megaphone">
        <div class="ql-toolbar">
            <a href="{{ route('reports.queue-activity.create') }}" class="tt-btn tt-btn--primary">
                <i class="bi bi-plus-lg"></i> New Activity
            </a>
        </div>

        <div class="ql-wrap">
            <table class="ql-table">
                <thead>
                    <tr>
                        <th>Plate No.</th>
                        <th>Route</th>
                        <th>Activity</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Passengers</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activities as $a)
                        <tr>
                            <td>{{ $a['plate_no'] }}</td>
                            <td>{{ $a['route'] }}</td>
                            <td>{{ $a['activity'] }}</td>
                            <td>{{ $a['date'] }}</td>
                            <td>{{ $a['time'] }}</td>
                            <td>{{ $a['passengers'] }} / {{ $a['capacity'] }}</td>
                            <td><span class="ql-badge ql-badge--{{ strtolower($a['status']) }}">{{ $a['status'] }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="ql-empty">No queue activity yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>

    <style>
        .ql-toolbar { display: flex; justify-content: flex-end; margin-bottom: 1rem; }
        .ql-wrap { overflow-x: auto; border: 1px solid #d3e0f2; border-radius: 8px; }
        .ql-table { width: 100%; border-collapse: collapse; text-align: center; }
        .ql-table th { background: #e8f0fb; color: #0a3d8f; padding: .65rem; font-weight: 700; }
        .ql-table td { padding: .65rem; border-top: 1px solid #e3ebf7; }
        .ql-empty { color: #8a97a8; padding: 1.2rem !important; }
        .ql-badge { display: inline-block; padding: .2rem .9rem; border-radius: 6px; font-size: .85rem; font-weight: 600; }
        .ql-badge--waiting   { background: #fdebc8; color: #a05a00; }
        .ql-badge--boarding  { background: #d9e8ff; color: #0a5bd3; }
        .ql-badge--departed  { background: #d7f5e3; color: #1a7f4b; }
        .ql-badge--cancelled { background: #fddede; color: #b42318; }
        .ql-success { margin-bottom: 1rem; padding: .8rem 1rem; background: #d7f5e3; border: 1px solid #a8e3c2; border-radius: 8px; color: #1a7f4b; }
    </style>
@endsection
