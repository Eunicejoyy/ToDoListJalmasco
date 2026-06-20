<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::orderBy('created_at', 'desc')->get();
        return view('todos.index', compact('todos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        Todo::create(['title' => $request->input('title')]);
        return redirect()->back();
    }

    public function update(Request $request, Todo $todo)
    {
        $data = $request->only(['title', 'completed']);
        if (isset($data['completed'])) {
            $data['completed'] = (bool) $data['completed'];
        }
        $todo->update($data);
        return redirect()->back();
    }

    public function destroy(Todo $todo)
    {
        $todo->delete();
        return redirect()->back();
    }
}
