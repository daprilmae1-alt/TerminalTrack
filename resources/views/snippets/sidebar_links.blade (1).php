{{-- ===== ADMIN SIDEBAR: ibutang tali sa "Vehicles" ug "Tickets" ===== --}}
<a href="{{ route('admin.companies.index') }}"
   class="{{ request()->routeIs('admin.companies.*') ? 'active' : '' }}">
    <i class="fa-solid fa-building"></i> Companies
</a>

{{-- ===== COMPANY SIDEBAR: ibutang sa ubos sa "Sales & Fees" ===== --}}
<a href="{{ route('company.profile.edit') }}"
   class="{{ request()->routeIs('company.profile.*') ? 'active' : '' }}">
    <i class="fa-solid fa-id-card"></i> Company Profile
</a>

{{-- I-copy ang parehas nga <li>/<a> structure ug icon style sa imong existing sidebar items. --}}
