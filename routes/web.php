<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/announcements', [AnnouncementController::class, 'index'])
    ->name('announcements.index');

Route::get('/announcements/create', [AnnouncementController::class, 'create'])
    ->middleware('auth')
    ->name('announcements.create');

Route::get('/announcements/{announcement}', [AnnouncementController::class, 'show'])
    ->name('announcements.show');

Route::get('/categories/{category}', [CategoryController::class, 'show'])
    ->name('categories.show');
