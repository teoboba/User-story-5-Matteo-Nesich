<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::where('is_accepted', true)
            ->with('category')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('announcements.index', [
            'announcements' => $announcements,
        ]);
    }

    public function create(): View
    {
        return view('announcements.create');
    }

    public function show(Announcement $announcement): View
    {
        if (! $announcement->is_accepted) {
            abort(404);
        }

        $announcement->load('category', 'user');

        return view('announcements.show', [
            'announcement' => $announcement,
        ]);
    }
}
