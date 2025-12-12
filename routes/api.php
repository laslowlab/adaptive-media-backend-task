<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\Statistics\ExpensiveBooksController;
use App\Http\Controllers\Statistics\PopularCategoriesController;
use App\Http\Controllers\Statistics\TopFantasyAndScienceFictionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/* BOOKS */
Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{id}', [BookController::class, 'show']);
Route::post('/books', [BookController::class, 'store']);

/* STATISTICS */
Route::get('/statistics/expensive-books', ExpensiveBooksController::class);
Route::get('/statistics/popular-categories', PopularCategoriesController::class);
Route::get('/statistics/top-fantasy-and-sci-fi', TopFantasyAndScienceFictionController::class);
