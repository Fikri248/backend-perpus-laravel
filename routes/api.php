<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookController;

Route::apiResource('books', BookController::class);
Route::post('books/{book}/borrow', [BookController::class, 'borrow']);
Route::post('books/{book}/return', [BookController::class, 'returnBook']);
