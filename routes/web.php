<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::resource('/authors', AuthorController::class)->except('show');
Route::resource('/books', BookController::class)->except('show');