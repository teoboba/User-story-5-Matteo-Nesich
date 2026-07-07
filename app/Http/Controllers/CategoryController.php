<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(Category $category): View
    {
        $announcements = $category->announcements()
            ->with('category')
            ->where('is_accepted', true)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('categories.show', [
            'category' => $category,
            'announcements' => $announcements,
        ]);
    }
}
