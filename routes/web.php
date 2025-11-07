<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

// Welcome page (Homepage)
Route::get('/', function () {
    return view('welcome');
});

// --- TODO ROUTES ---

// 1. Show the "create new task" form
Route::get('/todos/create', [TodoController::class, 'create']);

// 2. Store the new task (from the create form)
Route::post('/todos', [TodoController::class, 'store']);

// 3. Show the main list of all tasks
// (This MUST be below /todos/create or it will conflict)
Route::get('/todos', [TodoController::class, 'index']);

// 4. Show the detail page for a single task
Route::get('/todos/{id}', [TodoController::class, 'show']);

// 5. Show the "edit task" form
Route::get('/todos/{id}/edit', [TodoController::class, 'edit']);

// 6. Update the task (from the edit form)
Route::put('/todos/{id}', [TodoController::class, 'update']);

// 7. Delete the task
Route::delete('/todos/{id}', [TodoController::class, 'destroy']);