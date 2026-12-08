<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/books');

Route::get('/o-nama', [PageController::class, 'about']);
Route::get('/pozdrav/{name}', [PageController::class, 'greet']);
Route::get('/info', [PageController::class, 'info']);

Route::resource('authors', AuthorController::class);
Route::resource('books', BookController::class);
