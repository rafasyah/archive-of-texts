<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WorksController;
use App\Http\Controllers\ChapterController;
use App\Http\Controllers\CommentsController;
use App\Http\Controllers\ImagesController;
use App\Http\Controllers\TagsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('works', WorksController::class);
Route::resource('chapters', ChapterController::class);
Route::resource('images', ImagesController::class)->only(['create', 'store', 'destroy']);
Route::resource('comments', CommentsController::class)->only(['store']);
Route::resource('tags', TagsController::class);

require __DIR__.'/auth.php';
