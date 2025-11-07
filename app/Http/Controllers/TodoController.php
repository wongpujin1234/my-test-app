<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //2. Use the Model to get all records from the 'todos' table
        $todos = Todo::all(); 

        // 3. Send the $todos variable to a view named 'index'
        return view('index', ['todos' => $todos]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Todo::create($validated);

        // 3. Redirect back to the main list
        return redirect('/todos');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Find the todo by its ID
        $todo = Todo::findOrFail($id);
        
        // Pass the todo to the show view
        return view('show', ['todo' => $todo]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // 1. Find the todo by its ID
        $todo = Todo::findOrFail($id);
        
        // 2. Pass the todo to the 'edit' view
        return view('edit', ['todo' => $todo]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // 1. Find the todo
        $todo = Todo::findOrFail($id);

        // 2. Validate the data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // 3. Update the todo with the validated data
        $todo->update($validated);

        // 4. Redirect back to the detail page
        return redirect('/todos/' . $todo->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // 1. Find the todo
        $todo = Todo::findOrFail($id);

        // 2. Delete it
        $todo->delete();

        // 3. Redirect back to the main list
        return redirect('/todos');
    }
}
