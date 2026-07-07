<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\RevisorController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\WorkWithUsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/language/{locale}', [LanguageController::class, 'change'])
    ->name('language.change');

Route::get('/announcements', [AnnouncementController::class, 'index'])
    ->name('announcements.index');

Route::get('/search', [SearchController::class, 'index'])
    ->name('search.index');

Route::get('/announcements/create', [AnnouncementController::class, 'create'])
    ->middleware('auth')
    ->name('announcements.create');

Route::get('/announcements/{announcement}', [AnnouncementController::class, 'show'])
    ->name('announcements.show');

Route::get('/categories/{category}', [CategoryController::class, 'show'])
    ->name('categories.show');

Route::get('/lavora-con-noi', [WorkWithUsController::class, 'create'])
    ->middleware('auth')
    ->name('work-with-us.create');

Route::post('/lavora-con-noi', [WorkWithUsController::class, 'store'])
    ->middleware('auth')
    ->name('work-with-us.store');

Route::get('/revisor', [RevisorController::class, 'index'])
    ->middleware('auth')
    ->name('revisor.index');

Route::patch('/revisor/announcements/{announcement}/accept', [RevisorController::class, 'accept'])
    ->middleware('auth')
    ->name('revisor.announcements.accept');

Route::patch('/revisor/announcements/{announcement}/reject', [RevisorController::class, 'reject'])
    ->middleware('auth')
    ->name('revisor.announcements.reject');

Route::patch('/revisor/undo', [RevisorController::class, 'undo'])
    ->middleware('auth')
    ->name('revisor.undo');
