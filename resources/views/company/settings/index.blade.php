@extends('layouts.company')
@section('title', 'Settings')

@section('content')
@include('company._banner', [
    'title' => 'Settings',
    'sub'   => 'Choose how TerminalTrack notifies you and how reports and dates are shown.',
])

<form id="settingsForm" method="POST" action="{{ route('company.settings.update') }}">
  @csrf
  @method('PUT')

  <div class="co-set-grid">

    {{-- Notification Preferences --}}
    <section class="tt-card">
      <div class="tt-card__head"><i class="bi bi-bell"></i><h3>Notification Preferences</h3></div>

      <label class="co-check">
        <input type="checkbox" name="notify_trips" value="1" @checked(old('notify_trips', $settings->notify_trips))>
        <span><strong>New trip alerts</strong><small>Get notified when a trip is scheduled or changed.</small></span>
      </label>

      <label class="co-check">
        <input type="checkbox" name="notify_unassigned" value="1" @checked(old('notify_unassigned', $settings->notify_unassigned))>
        <span><strong>Unassigned vehicle alerts</strong><small>Get notified when a vehicle has no driver or conductor.</small></span>
      </label>

      <label class="co-check">
        <input type="checkbox" name="notify_daily" value="1" @checked(old('notify_daily', $settings->notify_daily))>
        <span><strong>Daily summary</strong><small>Receive a daily summary of sales and terminal fees.</small></span>
      </label>
    </section>

    {{-- Regional and Display --}}
    <section class="tt-card">
      <div class="tt-card__head"><i class="bi bi-globe2"></i><h3>Regional and Display</h3></div>

      <div class="tt-field">
        <label for="language">Language</label>
        <select id="language" name="language" class="tt-select">
          <option value="en"  @selected(old('language', $settings->language) === 'en')>English</option>
          <option value="fil" @selected(old('language', $settings->language) === 'fil')>Filipino</option>
        </select>
      </div>

      <div class="tt-field">
        <label for="timezone">Time Zone</label>
        <select id="timezone" name="timezone" class="tt-select">
          @foreach($timezones as $key => $label)
            <option value="{{ $key }}" @selected(old('timezone', $settings->timezone) === $key)>{{ $label }}</option>
          @endforeach
        </select>
      </div>

      <div class="co-set-row">
        <div class="tt-field">
          <label for="currency">Currency</label>
          <select id="currency" name="currency" class="tt-select">
            <option value="PHP" @selected(old('currency', $settings->currency) === 'PHP')>Philippine Peso (₱)</option>
            <option value="USD" @selected(old('currency', $settings->currency) === 'USD')>US Dollar ($)</option>
          </select>
        </div>

        <div class="tt-field">
          <label for="date_format">Date Format</label>
          <select id="date_format" name="date_format" class="tt-select">
            @foreach($dateFormats as $f)
              <option value="{{ $f }}" @selected(old('date_format', $settings->date_format) === $f)>{{ now()->format($f) }}</option>
            @endforeach
          </select>
        </div>
      </div>
    </section>
  </div>

  {{-- Report Defaults --}}
  <section class="tt-card co-card--spaced">
    <div class="tt-card__head"><i class="bi bi-bar-chart"></i><h3>Report Defaults</h3></div>

    <div class="co-set-row co-set-row--3">
      <div class="tt-field">
        <label for="default_range">Default Date Range</label>
        <select id="default_range" name="default_range" class="tt-select">
          @foreach(['today' => 'Today', 'last_7' => 'Last 7 days', 'last_30' => 'Last 30 days', 'this_month' => 'This month'] as $k => $label)
            <option value="{{ $k }}" @selected(old('default_range', $settings->default_range) === $k)>{{ $label }}</option>
          @endforeach
        </select>
      </div>

      <div class="tt-field">
        <label for="default_route_id">Default Route</label>
        <select id="default_route_id" name="default_route_id" class="tt-select @error('default_route_id') is-invalid @enderror">
          <option value="">All Routes</option>
          @foreach($routes as $r)
            <option value="{{ $r->id }}" @selected((string) old('default_route_id', $settings->default_route_id) === (string) $r->id)>
              {{ $r->origin }}@if($r->destination) – {{ $r->destination }}@endif
            </option>
          @endforeach
        </select>
      </div>

      <div class="tt-field">
        <label for="rows_per_page">Rows per Page</label>
        <select id="rows_per_page" name="rows_per_page" class="tt-select">
          @foreach([10, 25, 50, 100] as $n)
            <option value="{{ $n }}" @selected((int) old('rows_per_page', $settings->rows_per_page) === $n)>{{ $n }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <label class="co-check">
      <input type="checkbox" name="include_fees" value="1" @checked(old('include_fees', $settings->include_fees))>
      <span><strong>Include terminal fees in sales totals</strong><small>Show terminal fees as part of the total on sales reports.</small></span>
    </label>

    <div class="tt-form-actions">
      <button type="submit" form="resetForm" class="tt-btn co-rp-outline"
              onclick="return confirm('Reset all settings to default?')">Reset to Default</button>
      <button type="submit" class="tt-btn tt-btn--primary">Save Settings</button>
    </div>
  </section>
</form>

{{-- Separate form (forms can't be nested) --}}
<form id="resetForm" method="POST" action="{{ route('company.settings.reset') }}" hidden>
  @csrf
  @method('DELETE')
</form>
@endsection