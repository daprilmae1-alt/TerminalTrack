<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    // All of these also exist in the admin AnnouncementController::TYPES,
    // so the admin can edit a company announcement without a validation error.
    public const TYPES = ['Schedule Update', 'Service', 'Maintenance', 'Emergency', 'Promotion', 'General'];

    /** Only this company's own announcements. */
    private function mine()
    {
        return Announcement::where('user_id', auth()->id());
    }

    private function rules(): array
    {
        return [
            'title'   => ['required', 'string', 'max:255'],
            'type'    => ['required', 'in:' . implode(',', self::TYPES)],
            'status'  => ['required', 'in:active,inactive'],
            'message' => ['required', 'string', 'max:1000'],
        ];
    }

    public function index()
    {
        return view('company.announcements.index', [
            'announcements' => Announcement::where(fn ($q) => $q
                    ->where('user_id', auth()->id())
                    ->orWhereNull('user_id'))   // null = gi-post sa admin
                ->orderByDesc('published_at')->get(),
        ]);
    }

    public function create()
    {
        return view('company.announcements.form', [
            'announcement' => null,
            'types'        => self::TYPES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        Announcement::create($data + [
            'user_id'      => auth()->id(),
            'published_at' => now(),   // visible to passengers right away when Active
        ]);

        return redirect()->route('company.announcements.index')
            ->with('success', 'Announcement posted. Passengers can now see it.');
    }

    public function edit($id)
    {
        return view('company.announcements.form', [
            'announcement' => $this->mine()->findOrFail($id),
            'types'        => self::TYPES,
        ]);
    }

    public function update(Request $request, $id)
    {
        $announcement = $this->mine()->findOrFail($id);
        $announcement->update($request->validate($this->rules()));

        return redirect()->route('company.announcements.index')->with('success', 'Announcement updated.');
    }

    public function destroy($id)
    {
        $this->mine()->findOrFail($id)->delete();

        return redirect()->route('company.announcements.index')->with('success', 'Announcement deleted.');
    }
}