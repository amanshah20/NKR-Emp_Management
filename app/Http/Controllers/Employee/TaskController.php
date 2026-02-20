<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    /**
     * Display assigned tasks
     */
    public function index()
    {
        $tasks = Task::where('assigned_to', auth()->id())
            ->with('assignedBy')
            ->latest()
            ->paginate(15);

        return view('employee.tasks.index', compact('tasks'));
    }

    /**
     * Display the specified task
     */
    public function show(Task $task)
    {
        // Ensure task belongs to logged-in employee
        if ($task->assigned_to !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $task->load('assignedBy');
        return view('employee.tasks.show', compact('task'));
    }

    /**
     * Update task status
     */
    public function updateStatus(Request $request, Task $task)
    {
        // Ensure task belongs to logged-in employee
        if ($task->assigned_to !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
            'remarks' => 'nullable|string|max:500',
        ]);

        $updateData = [
            'status' => $validated['status'],
            'remarks' => $validated['remarks'],
        ];

        // If marking as completed, set completed_at timestamp
        if ($validated['status'] === 'completed') {
            $updateData['completed_at'] = now();
        }

        $task->update($updateData);

        return redirect()->route('employee.tasks.index')
            ->with('success', 'Task status updated successfully.');
    }
}
