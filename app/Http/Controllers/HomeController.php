<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $latestAnnouncements = Announcement::with('category')
            ->where('is_accepted', true)
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('latestAnnouncements'));
    }
}
