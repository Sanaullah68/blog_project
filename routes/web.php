<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/posts',[PostController::class, 'index']);

Route::resource('posts', PostController::class);
Route::get('/posts/{post}',[PostController::class,'show'])->name('posts.show');
