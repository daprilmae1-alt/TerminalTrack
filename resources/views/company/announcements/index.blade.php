@extends('layouts.company')
@section('title', 'Announcements')

@section('content')
@include('company._banner', [
    'title' => 'Announcements',
    'sub'   => 'Post notices for passengers, e.g. no trips to a certain place. Active announcements show on the passenger page right away.',
])

<section class="tt-card" style="padding:20px">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:8px">
    <h3 style="margin:0;color:#0b3f8f"><i class="bi bi-megaphone"></i> Announcements</h3>
    <a href="{{ route('company.announcements.create') }}" class="tt-btn tt-btn--primary">
      <i class="bi bi-plus-lg"></i> New Announcement
    </a>
  </div>

  <div class="tt-table-wrap">
    <table class="tt-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Title</th>
          <th>Type</th>
          <th>Message</th>
          <th>Published</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($announcements as $a)
          <tr>
            <td><strong>{{ $loop->iteration }}</strong></td>
            <td>{{ $a->title }}</td>
            <td>{{ $a->type }}</td>
            <td style="max-width:320px">{{ \Illuminate\Support\Str::limit($a->message, 90) }}</td>
            <td>{{ $a->published_at?->format('M j, Y · h:i A') ?? '—' }}</td>
            <td>
              <span class="tt-badge {{ strtolower($a->status) === 'active' ? 'tt-badge--ok' : 'tt-badge--warn' }}">
                {{ ucfirst($a->status) }}
              </span>
            </td>
            <td>
              @if ((int) $a->user_id === auth()->id())
                <div style="display:flex;gap:6px;align-items:center">
                  <a href="{{ route('company.announcements.edit', $a->id) }}" class="tt-btn tt-btn--primary"
                     style="height:32px;padding:0 12px;display:inline-flex;align-items:center;gap:6px">
                    <i class="bi bi-pencil-square"></i> Edit
                  </a>
                  <form method="POST" action="{{ route('company.announcements.destroy', $a->id) }}" style="margin:0"
                        onsubmit="return confirm('Delete this announcement?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="tt-btn"
                            style="height:32px;padding:0 12px;background:#ef4444;color:#fff;border:0">Delete</button>
                  </form>
                </div>
              @else
                <span class="tt-badge">From Admin</span>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="tt-empty">No announcements yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection