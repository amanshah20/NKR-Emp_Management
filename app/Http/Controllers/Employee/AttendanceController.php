<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;

class AttendanceController extends Controller
{
    /**
     * Display attendance history
     */
    public function index()
    {
        $attendances = Attendance::where('user_id', auth()->id())
            ->latest('date')
            ->paginate(15);

        return view('employee.attendance.index', compact('attendances'));
    }

    /**
     * Mark check-in
     */
    public function checkIn()
    {
        $user = auth()->user();
        
        // Check if already checked in today
        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', today())
            ->first();

        if ($todayAttendance) {
            return redirect()->route('employee.dashboard')
                ->with('error', 'You have already checked in today.');
        }

        // Create attendance record
        Attendance::create([
            'user_id' => $user->id,
            'date' => today(),
            'check_in' => now()->format('H:i:s'),
            'status' => 'present',
        ]);

        return redirect()->route('employee.dashboard')
            ->with('success', 'Checked in successfully at ' . now()->format('h:i A'));
    }

    /**
     * Mark check-out
     */
    public function checkOut()
    {
        $user = auth()->user();
        
        // Get today's attendance
        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', today())
            ->first();

        if (!$todayAttendance) {
            return redirect()->route('employee.dashboard')
                ->with('error', 'Please check in first.');
        }

        if ($todayAttendance->check_out) {
            return redirect()->route('employee.dashboard')
                ->with('error', 'You have already checked out today.');
        }

        // Update check-out time
        $todayAttendance->update([
            'check_out' => now()->format('H:i:s'),
        ]);

        return redirect()->route('employee.dashboard')
            ->with('success', 'Checked out successfully at ' . now()->format('h:i A'));
    }
}
