@php
    $news = \App\Models\Announcement::where('status', 'active')
        ->orderByDesc('published_at')->limit(5)->get();
@endphp
<div style="background:#fff;color:#1f2937;border:1px solid #dbe7f5;border-radius:12px;padding:16px;margin-top:16px">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
        <h3 style="margin:0">Announcements</h3>
        <a href="{{ route('company.announcements.index') }}" style="font-size:13px">Manage →</a>
    </div>
    @forelse ($news as $n)
        <p style="margin:0 0 10px"><strong>{{ $n->title }}</strong> <small>{{ $n->published_at->format('M d, Y') }}</small><br>{{ $n->message }}</p>
    @empty
        <p style="margin:0">No announcements yet.</p>
    @endforelse
</div>