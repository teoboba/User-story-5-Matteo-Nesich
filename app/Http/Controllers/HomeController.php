<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $latestAnnouncements = Announcement::where('is_accepted', true)
            ->with('category')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        return view('home', [
            'latestAnnouncements' => $latestAnnouncements,
        ]);
    }
}
