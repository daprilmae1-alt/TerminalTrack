<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    private const TYPES = ['Schedule', 'Safety', 'Info', 'Service', 'Urgent', 'Maintenance', 'General', 'Schedule Update', 'Emergency', 'Promotion'];
    private const STATUSES = ['Active', 'Inactive', 'Draft'];

    private function row(Announcement $a): array
    {
        return [
            'id'           => $a->id,
            'title'        => $a->title,
            'message'      => strip_tags($a->message),
            'type'         => $a->type,
            'published'    => optional($a->published_at)->format('Y-m-d h:i A'),
            'publish_date' => optional($a->published_at)->format('Y-m-d\TH:i'),
            'status'       => ucfirst($a->status),
        ];
    }

    public function index()
    {
        return view('pages.announcements.index', [
            'announcements' => Announcement::orderByDesc('published_at')->get()->map(fn ($a) => $this->row($a))->all(),
            'types'         => self::TYPES,
            'statuses'      => self::STATUSES,
        ]);
    }

    public function create()
    {
        return view('pages.announcements.create', [
            'categories' => ['General', 'Schedule Update', 'Maintenance', 'Emergency', 'Promotion'],
            'statuses'   => ['Active', 'Draft', 'Inactive'],
        ]);
    }

    private function publishAt(string $value, $current = null)
    {
        $date = \Carbon\Carbon::parse($value);
        if ($current && $current->isSameDay($date)) return $current;
        return $date->isToday() ? now() : $date;
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'title'        => 'required|string|max:255',
            'category'     => 'nullable|string|max:100',
            'publish_date' => 'required|date',
            'status'       => 'required|string|max:50',
            'message'      => 'required|string',
        ]);

        Announcement::create([
            'title'        => $v['title'],
            'message'      => trim(strip_tags($v['message'])),
            'type'         => $v['category'] ?? 'General',
            'status'       => strtolower($v['status']),
            'published_at' => $this->publishAt($v['publish_date']),
        ]);

        return redirect()->route('announcements.index')->with('success', 'Announcement published successfully!');
    }

    public function edit($id)
    {
        $a = Announcement::findOrFail($id);

        return view('pages.announcements.edit', [
            // the edit form's date input needs Y-m-d
            'announcement' => ['published' => optional($a->published_at)->format('Y-m-d')] + $this->row($a),
            'types'        => self::TYPES,
            'statuses'     => self::STATUSES,
        ]);
    }

    public function update(Request $request, $id)
    {
        $a = Announcement::findOrFail($id);

        $v = $request->validate([
            'title'     => 'required|string|max:255',
            'type'      => 'required|in:' . implode(',', self::TYPES),
            'status'    => 'required|in:' . implode(',', self::STATUSES),
            'published' => 'required|date',
            'message'   => 'required|string|max:1000',
        ]);

        $a->update([
            'title'        => $v['title'],
            'message'      => $v['message'],
            'type'         => $v['type'],
            'status'       => strtolower($v['status']),
            'published_at' => $this->publishAt($v['published'], $a->published_at),
        ]);

        return redirect()->route('announcements.index')->with('success', 'Announcement updated successfully.');
    }

    public function destroy($id)
    {
        Announcement::findOrFail($id)->delete();

        return redirect()->route('announcements.index')->with('success', 'Announcement deleted successfully.');
    }
}
