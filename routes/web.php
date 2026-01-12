<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;

Route::get('/', [BookController::class,'home'])->name('home');
Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
Route::resource('books', BookController::class);
Route::resource('categories', CategoryController::class);

Route::get('/books/{book}/download', [BookController::class, 'download']) ->name('books.download');
