<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

// Welcome page (Homepage)
Route::get('/', function () {
    return view('welcome');
});

// Todo list page
Route::get('/todos', [TodoController::class, 'index']);

// Todo detail page
Route::get('/todos/{id}', [TodoController::class, 'show']);

