<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        if ($search === '') {
            $announcements = Announcement::where('id', 0)->paginate(12);

            return view('search.index', [
                'announcements' => $announcements,
                'search' => $search,
            ]);
        }

        $announcements = Announcement::where('is_accepted', true)
            ->with('category')
            ->where(function ($query) use ($search) {
                $query->whereFullText(['title', 'description'], $search);

                $query->orWhereHas('category', function ($categoryQuery) use ($search) {
                    $categoryQuery->whereFullText('name', $search);
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $announcements->withQueryString();

        return view('search.index', [
            'announcements' => $announcements,
            'search' => $search,
        ]);
    }
}
