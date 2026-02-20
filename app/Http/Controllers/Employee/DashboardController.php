<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Task;
use App\Models\Leave;

class DashboardController extends Controller
{
    /**
     * Display employee dashboard
     */
    public function index()
    {
        $user = auth()->user();

        // Get today's attendance
        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', today())
            ->first();

        // Get task statistics
        $totalTasks = Task::where('assigned_to', $user->id)->count();
        $pendingTasks = Task::where('assigned_to', $user->id)
            ->where('status', 'pending')
            ->count();
        $inProgressTasks = Task::where('assigned_to', $user->id)
            ->where('status', 'in_progress')
            ->count();
        $completedTasks = Task::where('assigned_to', $user->id)
            ->where('status', 'completed')
            ->count();

        // Get upcoming tasks
        $upcomingTasks = Task::where('assigned_to', $user->id)
            ->where('status', '!=', 'completed')
            ->orderBy('deadline')
            ->take(5)
            ->get();

        // Get leave statistics
        $pendingLeaves = Leave::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();
        $approvedLeaves = Leave::where('user_id', $user->id)
            ->where('status', 'approved')
            ->whereYear('start_date', now()->year)
            ->sum('total_days');

        // Get recent leaves
        $recentLeaves = Leave::where('user_id', $user->id)
            ->latest()
            ->take(3)
            ->get();

        // Monthly attendance summary
        $monthlyAttendance = Attendance::where('user_id', $user->id)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->count();

        return view('employee.dashboard', compact(
            'todayAttendance',
            'totalTasks',
            'pendingTasks',
            'inProgressTasks',
            'completedTasks',
            'upcomingTasks',
            'pendingLeaves',
            'approvedLeaves',
            'recentLeaves',
            'monthlyAttendance'
        ));
    }
}
