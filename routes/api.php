<?php

use App\Http\Controllers\Api\BookController;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('books', BookController::class)
    ->only(['index', 'show', 'store'])
    ->names('api.books');

Route::get('/authors/{author}/books', function (Author $author) {
    return $author->books;
});
