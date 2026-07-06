<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::with('category')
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
        $announcement->load('category', 'user');

        return view('announcements.show', compact('announcement'));
    }
}
