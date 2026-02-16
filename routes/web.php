<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', fn () => redirect()->route('posts.index'));


use App\Http\Controllers\CategoryController;

Route::resource('posts', PostController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
