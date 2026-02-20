<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks
     */
    public function index()
    {
        $tasks = Task::with('assignedTo', 'assignedBy')
            ->latest()
            ->paginate(15);

        return view('admin.tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new task
     */
    public function create()
    {
        $employees = User::where('role_id', 2) // Get only employees
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.tasks.create', compact('employees'));
    }

    /**
     * Store a newly created task
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:users,id',
            'deadline' => 'required|date|after_or_equal:today',
            'priority' => 'required|in:low,medium,high,urgent',
        ]);

        Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'assigned_to' => $validated['assigned_to'],
            'assigned_by' => auth()->id(),
            'deadline' => $validated['deadline'],
            'priority' => $validated['priority'],
            'status' => 'pending',
        ]);

        return redirect()->route('admin.tasks.index')
            ->with('success', 'Task assigned successfully.');
    }

    /**
     * Display the specified task
     */
    public function show(Task $task)
    {
        $task->load('assignedTo', 'assignedBy');
        return view('admin.tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified task
     */
    public function edit(Task $task)
    {
        $employees = User::where('role_id', 2)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.tasks.edit', compact('task', 'employees'));
    }

    /**
     * Update the specified task
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:users,id',
            'deadline' => 'required|date',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);

        $task->update($validated);

        return redirect()->route('admin.tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified task
     */
    public function destroy(Task $task)
    {
        $task->delete();
        
        return redirect()->route('admin.tasks.index')
            ->with('success', 'Task deleted successfully.');
    }
}
