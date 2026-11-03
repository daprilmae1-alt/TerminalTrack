<form method="GET" action="{{ url()->current() }}" class="tt-filter-bar">
    {{ $slot }}
    <button type="submit" class="tt-btn tt-btn--primary tt-btn--search">
        <i class="bi bi-search"></i> Search
    </button>
</form>
 