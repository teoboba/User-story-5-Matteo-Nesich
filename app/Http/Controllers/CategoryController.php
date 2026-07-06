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
            ->latest()
            ->paginate(12);

        return view('categories.show', compact('category', 'announcements'));
    }
}
