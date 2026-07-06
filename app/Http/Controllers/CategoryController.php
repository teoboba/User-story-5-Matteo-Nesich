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
            ->latest()
            ->paginate(12);

        return view('categories.show', compact('category', 'announcements'));
    }
}
