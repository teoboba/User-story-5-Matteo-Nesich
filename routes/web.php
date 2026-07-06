<?php

use App\Models\Announcement;
use App\Models\Category;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $latestAnnouncements = Announcement::with('category')
        ->latest()
        ->take(6)
        ->get();

    return view('home', compact('latestAnnouncements'));
})->name('home');

Route::get('/announcements', function () {
    $announcements = Announcement::with('category')
        ->latest()
        ->paginate(12);

    return view('announcements.index', compact('announcements'));
})->name('announcements.index');

Route::view('/announcements/create', 'announcements.create')
    ->middleware('auth')
    ->name('announcements.create');

Route::get('/announcements/{announcement}', function (Announcement $announcement) {
    $announcement->load('category', 'user');

    return view('announcements.show', compact('announcement'));
})->name('announcements.show');

Route::get('/categories/{category}', function (Category $category) {
    $announcements = $category->announcements()
        ->with('category')
        ->latest()
        ->paginate(12);

    return view('categories.show', compact('category', 'announcements'));
})->name('categories.show');
