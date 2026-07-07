<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->q;

        if ($search === null) {
            $search = '';
        }

        $search = trim($search);

        if ($search === '') {
            $announcements = Announcement::where('id', 0)->paginate(12);

            return view('search.index', [
                'announcements' => $announcements,
                'search' => $search,
            ]);
        }

        $announcements = Announcement::where('is_accepted', true)
            ->join('categories', 'announcements.category_id', '=', 'categories.id')
            ->select('announcements.*')
            ->where(function ($query) use ($search) {
                $query->whereRaw(
                    'MATCH(announcements.title, announcements.description) AGAINST (? IN NATURAL LANGUAGE MODE)',
                    [$search]
                );

                $query->orWhereRaw(
                    'MATCH(categories.name) AGAINST (? IN NATURAL LANGUAGE MODE)',
                    [$search]
                );
            })
            ->orderBy('announcements.created_at', 'desc')
            ->paginate(12);

        $announcements->withQueryString();

        return view('search.index', [
            'announcements' => $announcements,
            'search' => $search,
        ]);
    }
}
