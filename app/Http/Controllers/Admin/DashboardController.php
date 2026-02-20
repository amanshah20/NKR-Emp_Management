<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Employee;
use App\Models\Task;
use App\Models\Leave;
use App\Models\Attendance;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function index()
    {
        // Get statistics
        $totalEmployees = User::where('role_id', 2)->count(); // role_id 2 = employee
        $presentToday = Attendance::whereDate('date', today())
            ->where('status', 'present')
            ->count();
        $pendingLeaves = Leave::where('status', 'pending')->count();
        $pendingTasks = Task::where('status', 'pending')->count();
        $completedTasks = Task::where('status', 'completed')->count();

        // Recent activities
        $recentLeaves = Leave::with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $upcomingDeadlines = Task::with('assignedTo')
            ->where('status', '!=', 'completed')
            ->where('deadline', '>=', today())
            ->orderBy('deadline')
            ->take(5)
            ->get();

        // Monthly attendance summary
        $monthlyAttendance = Attendance::whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        return view('admin.dashboard', compact(
            'totalEmployees',
            'presentToday',
            'pendingLeaves',
            'pendingTasks',
            'completedTasks',
            'recentLeaves',
            'upcomingDeadlines',
            'monthlyAttendance'
        ));
    }
}
