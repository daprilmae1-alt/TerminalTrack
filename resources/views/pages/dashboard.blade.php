    @extends('layouts.app')

    @section('title', 'Dashboard')

    @section('content')
        @php
            $firstName = explode(' ', auth()->user()->name ?? 'Wendy Mapalad')[0];
            $heroImage = is_file(public_path('images/banners/bus-lake.jpg')) ? 'bus-lake.jpg' : 'default.svg';
        @endphp

        <section class="tt-hero">
            <div class="tt-hero__img" style="background-image: url('{{ asset('images/banners/' . $heroImage) }}')"></div>
            <h1>{{ $greeting }}, {{ $firstName }}</h1>
            <p>Where would you like to go today?</p>
        </section>

        <div class="tt-quote">“Take stock, better journeys”</div>

        <div class="tt-dash">
            {{-- ============ Left column ============ --}}
            <div>
                <h2 class="tt-dash__title"><i class="bi bi-list-ul fg-blue"></i> Dashboard</h2>

                <div class="tt-stats">
                    @foreach ($stats as $stat)
                        <div class="tt-stat">
                            <div class="tt-stat__icon bg-{{ $stat['color'] }}"><i class="bi {{ $stat['icon'] }}"></i></div>
                            <div>
                                <div class="tt-stat__label">{{ $stat['label'] }}</div>
                                <div class="tt-stat__value fg-{{ $stat['color'] }}">
                                    {{ $stat['value'] }}
                                    <span class="tt-stat__delta {{ $stat['dir'] }}">
                                        <i class="bi bi-arrow-{{ $stat['dir'] }}"></i> {{ $stat['delta'] }}
                                    </span>
                                </div>
                                <div class="tt-stat__sub">vs. last week</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <x-card title="Queue activity today" icon="bi-bus-front">
                    <div class="tt-table-wrap">
                        <table class="tt-table">
                            <thead>
                                <tr><th>#</th><th>Unit</th><th>Route</th><th>Type</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                @forelse ($queue as $row)
                                    <tr>
                                        <td class="tt-num">{{ $loop->iteration }}</td>
                                        <td>{{ $row['unit'] }}</td>
                                        <td>{{ $row['route'] }}</td>
                                        <td>{{ $row['type'] }}</td>
                                        <td><x-status-badge :status="$row['status']" /></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="tt-empty">No queue activity yet today.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-card>

                <div class="tt-section-head">
                    <span><i class="bi bi-bar-chart-fill"></i> Revenue today</span>
                    <a href="{{ route('reports.revenue') }}">View Report</a>
                </div>
                <div class="tt-revenue">
                    @foreach ($revenue as $item)
                        <div>
                            <div class="tt-revenue__label">{{ $item['label'] }}</div>
                            <div class="tt-revenue__value">
                                ₱{{ number_format($item['value']) }}
                                <span class="tt-revenue__delta"><i class="bi bi-arrow-up"></i> {{ $item['delta'] }}%</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- ============ Right column ============ --}}
            <aside>
                <div class="tt-side-card">
                    <h3><i class="bi bi-megaphone" style="color:#ffb400"></i> Announcements</h3>
                    <ul class="tt-feed">
                        @foreach ($announcements as $a)
                            <li>
                                <strong>{{ $a['title'] }}</strong>
                                <small>{{ $a['date'] }}</small>
                                {{ $a['body'] }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="tt-side-card">
                    <h3 class="is-alert"><i class="bi bi-exclamation-circle"></i> Need Attention</h3>
                    <ul class="tt-feed tt-feed--alert">
                        @foreach ($attention as $item)
                            <li class="is-red"><strong>{{ $item['text'] }}</strong><span>{{ $item['count'] }}</span></li>
                        @endforeach
                    </ul>
                </div>

                <div class="tt-side-card">
                    <h3><i class="bi bi-megaphone"></i> Latest announcement</h3>
                    <ul class="tt-feed">
                        <li class="is-blue">
                            <strong>{{ $latest['tag'] }}</strong>
                            <small>{{ $latest['when'] }}</small>
                            {{ $latest['body'] }}
                        </li>
                    </ul>
                </div>
            </aside>
        </div>
    @endsection
