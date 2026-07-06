<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::with('category')
            ->where('is_accepted', true)
            ->latest()
            ->paginate(12);

        return view('announcements.index', compact('announcements'));
    }

    public function create(): View
    {
        return view('announcements.create');
    }

    public function show(Announcement $announcement): View
    {
        abort_unless($announcement->is_accepted, 404);

        $announcement->load('category', 'user');

        return view('announcements.show', compact('announcement'));
    }
}
