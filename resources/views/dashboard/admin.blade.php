@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    .banner{
        height:117px;border-radius:12px;position:relative;overflow:hidden;
        background:#0a3f8f url("{{ asset('images/admin-banner.png') }}") right center/auto 100% no-repeat;
        color:#fff;
    }
    .banner::before{
        content:"";position:absolute;inset:0;
        background:linear-gradient(90deg,#0a3f8f 0%,#0a3f8f 38%,rgba(10,63,143,0) 62%);
    }
    .banner div{position:relative;padding:36px 18px 0}
    .banner h1{font-size:22px;font-weight:700;letter-spacing:-.2px}
    .banner p{font-size:11px;margin-top:5px}
    .quote{margin:11px 0 0;font-size:9.5px;color:#0b3d7a}

    .grid{display:grid;grid-template-columns:minmax(0,1fr) 246px;gap:16px;margin-top:14px;align-items:start}
    .card{background:#f8fcff;border:1px solid #d3e5f5;border-radius:5px}

    .title{display:flex;align-items:center;gap:7px;font-size:20px;font-weight:700;color:#0a4c9a;margin:3px 0 11px 3px}
    .title svg{width:14px;height:14px;color:#0a84ff}

    .stats{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
    .stat{display:flex;flex-direction:row;align-items:center;gap:11px;height:82px;padding: 10px}
    .car.stat{display:flex;flex-direction:row;height:auto;min-height:82px;}
    .ico{width:38px;height:38px;border-radius:50%;display:grid;place-items:center;color:#fff;flex:none}
    .ico svg{width:19px;height:19px}
    .blue{background:#0a84ff}.amber{background:#fbb100}.green{background:#10b981}
    .purple{background:#a855f7}.red{background:#f43f5e}.cyan{background:#06b6d4}
    .stat .l{font-size:10.5px;font-weight:700;color:#0a4c9a}
    .stat .v{display:flex;align-items:baseline;gap:9px;margin-top:1px}
    .stat .v b{font-size:26px;font-weight:700;line-height:1.1}
    .stat .v b.blue{background:none;color:#0a84ff}.stat .v b.amber{background:none;color:#fbb100}
    .stat .v b.green{background:none;color:#10b981}.stat .v b.purple{background:none;color:#a855f7}
    .stat .v b.red{background:none;color:#f43f5e}.stat .v b.cyan{background:none;color:#06b6d4}
    .d{font-size:8.5px;font-weight:600}
    .up{color:#10b981}.down{color:#5a7fa8}.flat{color:#5a7fa8}
    .stat small{display:block;font-size:7.5px;color:#6f93b8;margin-top:1px}

    .panel{margin-top:13px;padding:12px 10px 8px}
    .panel h3,.side-card h3{display:flex;align-items:center;gap:7px;font-size:12.5px;font-weight:700;color:#0a56b3}
    .panel h3 svg,.side-card h3 svg{width:14px;height:14px}
    table{width:100%;border-collapse:collapse;margin-top:9px}
    th{background:#e1effa;color:#0a84ff;font-size:7.5px;font-weight:700;text-align:left;padding:0 8px;height:20px}
    td{font-size:7.5px;padding:0 8px;height:30px;color:#0b3d7a;border-bottom:1px solid #e6f0f9}
    tr:last-child td{border-bottom:0}
    .pill{display:inline-block;min-width:36px;text-align:center;padding:5px 8px;border-radius:4px;font-size:7px;font-weight:500}
    .s-active{background:#bdf0d3;color:#1b8a4b}
    .s-on_trip{background:#ffe6a0;color:#a8730a}
    .s-loading,.s-pending{background:#ffdba5;color:#b06a0a}
    .s-on_queue{background:#bfe3f7;color:#1d6f9f}

    .rev-h{display:flex;justify-content:space-between;align-items:center;margin:14px 0 6px}
    .rev-h h3{display:flex;align-items:center;gap:7px;font-size:12.5px;font-weight:700;color:#0b3d7a}
    .rev-h h3 svg{width:11px;height:11px}
    .rev-h a{font-size:7.5px;color:#0a84ff}
    .rev{display:grid;grid-template-columns:233px 236px 1fr;background:#0066c6;color:#fff;border-radius:3px;height:70px;padding:12px 12px 0}
    .rev span{font-size:8.5px;display:block}
    .rev b{font-size:19px;font-weight:700;margin-right:9px}
    .rev i{font-style:normal;font-size:8px;color:#4ef0b0}
    .rev em{font-style:normal;font-size:8px;color:#9aa;opacity:.8}

    .side-card{padding:12px 11px;margin-bottom:14px}
    .side-card h3 svg{width:15px;height:15px}
    .ann{list-style:none;margin-top:10px}
    .ann li{position:relative;padding-left:12px;margin-bottom:9px}
    .ann li::before{content:"";position:absolute;left:1px;top:3px;width:5px;height:5px;border-radius:50%;background:#fbb100}
    .ann b{display:block;font-size:9px;font-weight:600;color:#0a4c9a}
    .ann small{display:block;font-size:7px;color:#6f93b8;margin-top:2px}
    .ann p{font-size:7.5px;line-height:1.45;color:#0b3d7a;margin-top:3px}
    .att h3{color:#f43f5e;font-size:12.5px}
    .att ul{list-style:none;margin-top:10px}
    .att li{position:relative;display:flex;justify-content:space-between;padding:0 4px 0 12px;margin-bottom:21px;font-size:9px;font-weight:600;color:#0a4c9a}
    .att li::before{content:"";position:absolute;left:1px;top:3px;width:5px;height:5px;border-radius:50%;background:#f43f5e}
    .att li:last-child{margin-bottom:6px}
    .att li i{font-style:normal;color:#f43f5e;font-weight:500}
    .latest ul li::before{background:#0a84ff}
    .empty{font-size:8px;color:#6f93b8;padding:12px 4px}

    @media (max-width:1000px){.grid{grid-template-columns:1fr}.stats{grid-template-columns:repeat(2,1fr)}}
    @media (max-width:560px){.stats{grid-template-columns:1fr}.rev{grid-template-columns:1fr;height:auto;padding-bottom:12px;gap:8px}}
</style>
@endpush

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
                            @if ($s['delta'] > 0)<span class="d up">↑ {{ $s['delta'] }}</span>
                            @elseif ($s['delta'] < 0)<span class="d down">↓ {{ abs($s['delta']) }}</span>
                            @else<span class="d flat">–</span>@endif
                        </div>
                        <small>vs. last week</small>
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

        <section class="card side-card att">
            <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v6M12 16.500h.01"/></svg>Need Attention</h3>
            <ul>
                @foreach ($attention as $item)
                    <li><span>{{ $item['text'] }}</span><i>!</i></li>
                @endforeach
            </ul>
            @if ($attention->isEmpty())<p class="empty">Nothing needs attention.</p>@endif
        </section>

        <section class="card side-card latest">
            <h3><svg viewBox="0 0 24 24" fill="none" stroke="#0a84ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11v3a1 1 0 0 0 1 1h3l6 4V6L7 10H4a1 1 0 0 0-1 1zM17 8a5 5 0 0 1 0 8"/></svg>Latest announcement</h3>
            @if ($latest)
                <ul class="ann">
                    <li>
                        <b>{{ $latest->title }}</b>
                        <small>{{ $latest->published_at->isToday() ? 'Today' : $latest->published_at->format('F j, Y') }}</small>
                        <p>{{ $latest->message }}</p>
                    </li>
                </ul>
            @else
                <p class="empty">No announcements yet.</p>
            @endif
        </section>
    </aside>
</div>
@endsection
