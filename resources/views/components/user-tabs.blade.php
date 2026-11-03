<nav class="tt-tabs" aria-label="User management sections">
    <a href="{{ Route::has('users.index') ? route('users.index') : '#' }}"
       class="tt-tab {{ request()->routeIs('users.index') ? 'is-active' : '' }}">Users</a>
    <a href="{{ Route::has('users.roles') ? route('users.roles') : '#' }}"
       class="tt-tab {{ request()->routeIs('users.roles') ? 'is-active' : '' }}">Roles &amp; Permissions</a>
</nav>