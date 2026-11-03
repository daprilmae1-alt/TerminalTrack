@php
    $user      = auth()->user();
    $role      = strtolower($user->role ?? 'admin');
    $roleLabel = $role === 'admin' ? 'Administrator' : ucfirst($role);

    // IMPORTANT: your old topbar printed the number "3" from somewhere.
    // Put that same expression here (e.g. $unreadCount, $notifications->count()).
    $notifCount = $notificationCount ?? 0;
@endphp

<header class="tt-topbar">
    <div class="tt-topbar__left">
        <button type="button" data-sidebar-toggle aria-label="Toggle menu"><i class="bi bi-list"></i></button>
    </div>

    <div class="tt-topbar__right">
        <button type="button" class="tt-bell" aria-label="Notifications">
            <i class="bi bi-bell"></i>
            @if ($notifCount > 0)<span class="tt-count">{{ $notifCount }}</span>@endif
        </button>

        <div class="tt-user">
            <span class="tt-avatar"><i class="bi bi-person"></i></span>
            <div>
                <strong>{{ $user->name }}</strong>
                <small>{{ $roleLabel }}</small>
            </div>
        </div>
    </div>
</header>