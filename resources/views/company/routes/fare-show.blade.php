@extends('layouts.company')
@section('title', $r->name . ' Fares')

@section('content')
@include('company._banner', ['title' => $r->name, 'sub' => 'Full fare table for this route.'])

<section class="tt-card co-card--spaced">
  <div class="tt-card__head" style="display:flex;align-items:center;gap:10px">
    <i class="bi bi-signpost-split"></i>
    <h3 style="margin:0">{{ $r->name }}</h3>
    @if($r->distance_km)<small class="co-muted">{{ number_format($r->distance_km) }} km</small>@endif
    <a href="{{ route('company.routes.fare-list') }}" class="tt-btn tt-btn--soft" style="margin-left:auto;height:44px;padding:0 24px;font-size:15px;font-weight:700">
      <i class="bi bi-arrow-left"></i> Back
    </a>
  </div>

  <div class="tt-table-wrap">
    <table class="tt-table">
      <thead>
        <tr>
          <th>#</th><th>Stop / destination</th>
          @foreach($types as $t)<th>{{ $t }} fare</th>@endforeach
        </tr>
      </thead>
      <tbody>
        @foreach($r->stops as $i => $stop)
          <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $stop->name }}{{ $i === 0 ? ' (origin)' : '' }}</td>
            @foreach($types as $t)
              @php $amount = optional($stop->fares->firstWhere('vehicle_type', $t))->amount; @endphp
              <td>
                @if($i === 0) –
                @elseif($amount !== null && $amount !== '') <strong>₱{{ number_format($amount, 2) }}</strong>
                @else <span class="co-muted">Not set</span>
                @endif
              </td>
            @endforeach
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</section>
@endsection