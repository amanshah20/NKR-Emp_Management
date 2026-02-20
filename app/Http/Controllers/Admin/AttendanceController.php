<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\User;

class AttendanceController extends Controller
{
    /**
     * Display attendance records
     */
    public function index(Request $request)
    {
        $query = Attendance::with('user');

        // Filter by date
        if ($request->has('date') && $request->date) {
            $query->whereDate('date', $request->date);
        } else {
            // Default to today
            $query->whereDate('date', today());
        }

        // Filter by employee
        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        $attendances = $query->latest('date')->paginate(15);

        // Get all employees for filter
        $employees = User::where('role_id', 2)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.attendance.index', compact('attendances', 'employees'));
    }

    /**
     * Show monthly attendance report
     */
    public function monthlyReport(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $employees = User::where('role_id', 2)
            ->where('is_active', true)
            ->with(['attendance' => function ($query) use ($month, $year) {
                $query->whereMonth('date', $month)
                    ->whereYear('date', $year);
            }])
            ->get();

        // Calculate summary for each employee
        $attendanceSummary = $employees->map(function ($employee) {
            $totalDays = $employee->attendance->count();
            $presentDays = $employee->attendance->where('status', 'present')->count();
            $absentDays = $employee->attendance->where('status', 'absent')->count();
            $halfDays = $employee->attendance->where('status', 'half_day')->count();
            $lateDays = $employee->attendance->where('status', 'late')->count();

            return [
                'employee' => $employee,
                'total_days' => $totalDays,
                'present_days' => $presentDays,
                'absent_days' => $absentDays,
                'half_days' => $halfDays,
                'late_days' => $lateDays,
            ];
        });

        return view('admin.attendance.monthly', compact('attendanceSummary', 'month', 'year'));
    }
}
