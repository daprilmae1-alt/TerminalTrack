@php $user = auth()->user(); @endphp

<header class="tt-topbar">
    <div class="tt-topbar__left">
        <button type="button" data-sidebar-toggle aria-label="Toggle menu"><i class="bi bi-list"></i></button>
    </div>

    <div class="tt-topbar__right">
        <a href="{{ route('user.announcements') }}" class="tt-bell" aria-label="Announcements"><i class="bi bi-bell"></i></a>

        <a href="{{ route('user.profile') }}" class="tt-user">
            <span class="tt-avatar"><i class="bi bi-person"></i></span>
            <div>
                <strong>{{ $user->name }}</strong>
                <small>Passenger</small>
            </div>
        </a>
    </div>
</header>