<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/create', [PostController::class, 'create']);
Route::post('/store', [PostController::class, 'ourStore'])->name('store');
Route::get('/', [PostController::class, 'index'])->name('home');

// Edit & Update
Route::get('/edit/{id}', [PostController::class, 'edit'])->name('posts.edit');
Route::post('/update/{id}', [PostController::class, 'update'])->name('posts.update');

// Delete
Route::delete('/delete/{id}', [PostController::class, 'destroy'])->name('posts.delete');

