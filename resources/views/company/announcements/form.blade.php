@extends('layouts.company')
@section('title', $announcement ? 'Edit Announcement' : 'New Announcement')

@section('content')
@php $editing = (bool) $announcement; @endphp

@include('company._banner', [
    'title' => $editing ? 'Edit Announcement' : 'New Announcement',
    'sub'   => 'Example: "No trips to Mainit today because of road repairs."',
])

<style>
  .an-form label{display:block;font-size:12px;font-weight:600;color:#0b2e6b;margin:14px 0 4px}
  .an-form input,.an-form select,.an-form textarea{width:100%;padding:10px 12px;border:1px solid #dbeefa;background:#f1f9fe;border-radius:10px;font:inherit;box-sizing:border-box}
  .an-form textarea{min-height:130px;resize:vertical}
  .an-form .row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
  @media (max-width:600px){.an-form .row{grid-template-columns:1fr}}
</style>

<section class="tt-card" style="padding:20px;max-width:760px">
  <form class="an-form" method="POST"
        action="{{ $editing ? route('company.announcements.update', $announcement->id) : route('company.announcements.store') }}">
    @csrf
    @if($editing) @method('PUT') @endif

    <label for="title">Title</label>
    <input id="title" name="title" value="{{ old('title', $announcement->title ?? '') }}" maxlength="255" required
           placeholder="e.g. No trips to Mainit today">

    <div class="row">
      <div>
        <label for="type">Type</label>
        <select id="type" name="type" required>
          @foreach($types as $t)
            <option value="{{ $t }}" @selected(old('type', $announcement->type ?? 'Schedule Update') === $t)>{{ $t }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label for="status">Status</label>
        <select id="status" name="status" required>
          @foreach(['active' => 'Active (visible to passengers)', 'inactive' => 'Inactive (hidden)'] as $val => $text)
            <option value="{{ $val }}" @selected(old('status', strtolower($announcement->status ?? 'active')) === $val)>{{ $text }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <label for="message">Message</label>
    <textarea id="message" name="message" maxlength="1000" required
              placeholder="Write the details for passengers...">{{ old('message', $announcement->message ?? '') }}</textarea>

    <div style="display:flex;gap:8px;margin-top:18px">
      <button type="submit" class="tt-btn tt-btn--primary">
        <i class="bi bi-send"></i> {{ $editing ? 'Save Changes' : 'Post Announcement' }}
      </button>
      <a href="{{ route('company.announcements.index') }}" class="tt-btn">Cancel</a>
    </div>
  </form>
</section>
@endsection