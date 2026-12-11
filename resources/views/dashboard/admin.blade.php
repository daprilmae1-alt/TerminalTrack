@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $icons = [
        'bus'       => '<path d="M5 4h14a1 1 0 0 1 1 1v11H4V5a1 1 0 0 1 1-1zM4 11h16M7 20v-4M17 20v-4"/>',
        'queue'     => '<path d="M5 4h14a1 1 0 0 1 1 1v11H4V5a1 1 0 0 1 1-1zM4 10h16M8 20v-4M16 20v-4"/>',
        'calendar'  => '<path d="M5 5h14a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zM8 3v4M16 3v4M4 10h16M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01"/>',
        'megaphone' => '<path d="M3 11v3a1 1 0 0 0 1 1h3l6 4V6L7 10H4a1 1 0 0 0-1 1zM17 8a5 5 0 0 1 0 8"/>',
        'clipboard' => '<path d="M9 4h6v3H9zM7 5H6a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1h-1M9 12h6M9 16h4"/>',
        'people'    => '<circle cx="9" cy="8" r="3.500"/><path d="M2.500 20c.5-3.500 3-5.500 6.500-5.500s6 2 6.500 5.500M16 5a3.500 3.500 0 0 1 0 6.500M18 14.500c2 .7 3.200 2.500 3.500 5.500"/>',
    ];
    $money = fn ($n) => '₱' . number_format($n);
    $pct = function ($p) {
        if ($p === null) return '';
        return ($p >= 0 ? '↑ ' : '↓ ') . abs($p) . '%';
    };
@endphp

<div class="adm-dash">

<section class="banner">
    <div>
        <h1>{{ $greeting }}, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</h1>
        <p>Where would you like to go today?</p>
    </div>
</section>

<p class="quote">"Take stock, better journeys"</p>

<div class="grid">
    <div>
        <h2 class="title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.200" stroke-linecap="round"><path d="M9 6h12M9 12h12M9 18h12M3 6h.01M3 12h.01M3 18h.01"/></svg>Dashboard
        </h2>

        <div class="stats">
            @foreach ($stats as $s)
                <div class="card stat">
                    <span class="ico {{ $s['color'] }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.800" stroke-linecap="round" stroke-linejoin="round">{!! $icons[$s['icon']] !!}</svg></span>
                    <div>
                        <div class="l">{{ $s['label'] }}</div>
                        <div class="v">
                            <b class="{{ $s['color'] }}">{{ $s['value'] }}</b>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <section class="card panel">
            <h3>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $icons['bus'] !!}</svg>Queue activity today
            </h3>
            <table>
                <thead><tr><th style="width:12%">#</th><th style="width:22%">Unit</th><th style="width:26%">Route</th><th style="width:20%">Type</th><th>Status</th></tr></thead>
                <tbody>
                @foreach ($queue as $i => $trip)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $trip->vehicle->plate_no }}</td>
                        <td>{{ $trip->route }}</td>
                        <td>{{ $trip->vehicle->type }}</td>
                        <td><span class="pill s-{{ $trip->status }}">{{ ucwords(str_replace('_', ' ', $trip->status)) }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @if ($queue->isEmpty())<p class="empty">No trips in the queue right now.</p>@endif
        </section>

        <div class="rev-h">
            <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.500"><path d="M4 4h16v16H4zM10 4v16M15 4v16"/></svg>Revenue today</h3>
            <a href="#">View Report</a>
        </div>
        <div class="rev">
            <div><span>Ticket Sales</span><b>{{ $money($revenue['sales']) }}</b><i>{{ $pct($revenue['sales_pct']) }}</i></div>
            <div><span>Terminal Fees</span><b>{{ $money($revenue['fees']) }}</b><i>{{ $pct($revenue['fees_pct']) }}</i></div>
            <div><span>Total Revenue</span><b>{{ $money($revenue['total']) }}</b><i>{{ $pct($revenue['total_pct']) }}</i></div>
        </div>
    </div>

    <aside>
        <section class="card side-card">
            <h3><svg viewBox="0 0 24 24" fill="none" stroke="#fbb100" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11v3a1 1 0 0 0 1 1h3l6 4V6L7 10H4a1 1 0 0 0-1 1zM17 8a5 5 0 0 1 0 8"/></svg>Announcements</h3>
            <ul class="ann">
                @foreach ($announcements as $a)
                    <li>
                        <b>{{ $a->title }}</b>
                        <small>{{ $a->published_at->format('F j, Y') }}</small>
                        <p>{{ $a->message }}</p>
                    </li>
                @endforeach
            </ul>
            @if ($announcements->isEmpty())<p class="empty">No announcements yet.</p>@endif
        </section>
    </aside>
</div>

</div>{{-- /.adm-dash --}}
@endsection