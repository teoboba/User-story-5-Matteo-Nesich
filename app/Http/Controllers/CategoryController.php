<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function show(Category $category)
    {
        $announcements = $category->announcements()
            ->where('is_accepted', true)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('categories.show', [
            'category' => $category,
            'announcements' => $announcements,
        ]);
    }
}
