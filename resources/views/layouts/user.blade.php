<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | TerminalTrack</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/terminaltrack.css') }}">
    <link rel="stylesheet" href="{{ asset('css/passenger.css') }}">
    @stack('styles')
</head>
<body>
<div class="tt-shell">
    @include('partials.user-sidebar')

    <div class="tt-main">
        @include('partials.user-topbar')

        <main class="tt-content">
            @if (session('success'))
                <div class="tt-alert" data-flash role="status">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="tt-alert" data-flash role="alert" style="background:#fdecec;color:#a52a2e;border-color:#f5c2c4">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="tt-alert" role="alert" style="background:#fdecec;color:#a52a2e;border-color:#f5c2c4">
                    <strong>Please fix the following:</strong>
                    <ul style="margin:4px 0 0 18px">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="{{ asset('js/terminaltrack.js') }}"></script>
@stack('scripts')
<script>
    setTimeout(function () {
        document.querySelectorAll('[data-flash]').forEach(function (el) { el.remove(); });
    }, 4000);
</script>
</body>
</html>
