<?php

namespace App\Http\Controllers;

use App\Models\Announcement;

class HomeController extends Controller
{
    public function index()
    {
        $latestAnnouncements = Announcement::where('is_accepted', true)
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        return view('home', [
            'latestAnnouncements' => $latestAnnouncements,
        ]);
    }
}
