<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::latest()->get();

        return view('index', compact('tasks'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(['title' => ['required', 'string', 'max:255'], 'description' => ['required', 'string']]);

        Task::create(['title' => $validated['title'], 'description' => $validated['description'], 'status' => 'en_cours']);

        return redirect()->route('tasks.index');
    }

    public function edit(Task $task)
    {
        return view('edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate(['title' => ['required', 'string', 'max:255'], 'description' => ['required', 'string']]);

        $task->update($validated);

        return redirect()->route('tasks.index');
    }

    public function terminer(Task $task)
    {
        $task->update(['status' => 'terminee']);

        return redirect()->route('tasks.index');
    }

    public function confirmDelete(Task $task)
    {
        return view('delete', compact('task'));
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index');
    }
}
