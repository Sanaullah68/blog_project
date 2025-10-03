<?php

use App\Http\Controllers\CommentsController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\LikeController;
Route::get('/', function () {
    return view('welcome');
});

// Dashboard for authenticated users
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard view
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/comments', [CommentsController::class, 'store'])->name('comments.store')->middleware('auth');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Authenticated post management (create, store, edit, update, delete)
    Route::resource('posts', PostController::class)->except(['index','show']);
});

// Public routes for posts (anyone can see)
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
Route::post('/posts/{post}/like', [LikeController::class, 'store'])->name('posts.like');
Route::delete('/posts/{post}/like', [LikeController::class, 'destroy'])->name('posts.unlike');

require __DIR__.'/auth.php';
