<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        // Sample data from the design – replace with Eloquent queries.
        $announcements = [
            ['title' => 'Holiday Schedule',     'message' => 'The terminal will operate on a holiday schedule on May 1, 2025. Please plan...', 'type' => 'Schedule',    'published' => '2025-04-29 08:00 AM', 'status' => 'Active'],
            ['title' => 'Safety Reminder',      'message' => 'For your safety, please fasten your seatbelt properly at all times...',          'type' => 'Safety',      'published' => '2025-04-28 10:30 AM', 'status' => 'Active'],
            ['title' => 'Route Update',         'message' => 'Route TC-004 (Manila - Baguio) has a new schedule effective May 1...',          'type' => 'Info',        'published' => '2025-04-27 02:00 PM', 'status' => 'Active'],
            ['title' => 'Ticketing Advisory',   'message' => 'Online ticketing is temporarily unavailable from 10:00 PM to 12:00 AM...',      'type' => 'Service',     'published' => '2025-04-26 07:45 PM', 'status' => 'Active'],
            ['title' => 'Weather Advisory',     'message' => 'Due to heavy rains, some routes may experience delays. Please check for...',    'type' => 'Urgent',      'published' => '2025-04-25 09:30 AM', 'status' => 'Active'],
            ['title' => 'Terminal Maintenance', 'message' => 'The terminal will be closed for routine maintenance on April 30, 2025...',      'type' => 'Maintenance', 'published' => '2025-04-24 05:00 PM', 'status' => 'Inactive'],
        ];

        // Add announcements saved from the Add Announcement form (newest first)
        foreach (session('new_announcements', []) as $new) {
            array_unshift($announcements, [
                'title'     => $new['title'],
                'message'   => strip_tags($new['message']),
                'type'      => $new['category'] ?? 'General',
                'published' => date('Y-m-d h:i A', strtotime($new['publish_date'])),
                'status'    => $new['status'],
            ]);
        }

        return view('pages.announcements.index', [
            'announcements' => $announcements,
            'types'         => ['Schedule', 'Safety', 'Info', 'Service', 'Urgent', 'Maintenance', 'General', 'Schedule Update', 'Emergency', 'Promotion'],
            'statuses'      => ['Active', 'Inactive', 'Draft'],
        ]);
    }

    // Display Add Announcement Form
    public function create()
    {
        return view('pages.announcements.create', [
            'categories' => ['General', 'Schedule Update', 'Maintenance', 'Emergency', 'Promotion'],
            'statuses'   => ['Active', 'Draft', 'Inactive'],
        ]);
    }

    // Save Announcement
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'category'     => 'nullable|string|max:100',
            'publish_date' => 'required|date',
            'status'       => 'required|string|max:50',
            'message'      => 'required|string',
            'attachment'   => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('announcements', 'public');
        }

        $newAnnouncements = session('new_announcements', []);

        $newAnnouncements[] = [
            'id'           => 'AN-' . str_pad(count($newAnnouncements) + 1, 3, '0', STR_PAD_LEFT),
            'title'        => $validated['title'],
            'category'     => $validated['category'] ?? null,
            'publish_date' => $validated['publish_date'],
            'status'       => $validated['status'],
            'message'      => $validated['message'],
            'attachment'   => $attachmentPath,
        ];

        session(['new_announcements' => $newAnnouncements]);

        return redirect()
            ->route('announcements.index')
            ->with('success', 'Announcement published successfully!');
    }
}