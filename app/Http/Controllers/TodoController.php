<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo; // Make sure Todo is imported

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todos = Todo::all();
        return view('index', ['todos' => $todos]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // This just shows the create form view
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the incoming data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Create the new Todo using the $fillable fields
        Todo::create($validated);

        // Redirect back to the main list
        return redirect('/todos');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $todo = Todo::findOrFail($id);
        return view('show', ['todo' => $todo]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Find the todo we want to edit
        $todo = Todo::findOrFail($id);
        
        // Pass the todo data to the 'edit' view
        return view('edit', ['todo' => $todo]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Find the todo to update
        $todo = Todo::findOrFail($id);

        // Validate the data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Update the todo with the new data
        $todo->update($validated);

        // Redirect back to the detail page
        return redirect('/todos/' . $todo->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Find the todo to delete
        $todo = Todo::findOrFail($id);

        // Delete it
        $todo->delete();

        // Redirect back to the main list
        return redirect('/todos');
    }
}