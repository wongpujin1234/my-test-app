<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

// Welcome page (Homepage)
Route::get('/', function () {
    return view('welcome');
});

// NEW: Show the form to create a todo
Route::get('/todos/create', [TodoController::class, 'create']);

// NEW: Store the new todo in the database
Route::post('/todos', [TodoController::class, 'store']);

// Todo list page (move this below 'create' to avoid conflicts)
Route::get('/todos', [TodoController::class, 'index']);

// Todo detail page
Route::get('/todos/{id}', [TodoController::class, 'show']);

// NEW: Show the form to EDIT a todo
Route::get('/todos/{id}/edit', [TodoController::class, 'edit']);

// NEW: Update the todo in the database
Route::put('/todos/{id}', [TodoController::class, 'update']);

Route::delete('/todos/{id}', [TodoController::class, 'destroy']);