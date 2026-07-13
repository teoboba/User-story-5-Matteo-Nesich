<?php

namespace App\Http\Controllers;

use App\Models\Announcement;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::where('is_accepted', true)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('announcements.index', [
            'announcements' => $announcements,
        ]);
    }

    public function create()
    {
        return view('announcements.create');
    }

    public function show(Announcement $announcement)
    {
        $announcement->load('images');

        if (! $announcement->is_accepted) {
            abort(404);
        }

        return view('announcements.show', [
            'announcement' => $announcement,
        ]);
    }
}
