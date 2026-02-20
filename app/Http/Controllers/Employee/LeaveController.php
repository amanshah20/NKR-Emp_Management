<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Leave;
use Carbon\Carbon;

class LeaveController extends Controller
{
    /**
     * Display leave requests
     */
    public function index()
    {
        $leaves = Leave::where('user_id', auth()->id())
            ->with('approver')
            ->latest()
            ->paginate(15);

        return view('employee.leaves.index', compact('leaves'));
    }

    /**
     * Show the form for creating a new leave request
     */
    public function create()
    {
        return view('employee.leaves.create');
    }

    /**
     * Store a newly created leave request
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'leave_type' => 'required|in:casual,sick,earned,maternity,paternity,unpaid',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:500',
        ]);

        // Calculate total days
        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);
        $totalDays = $startDate->diffInDays($endDate) + 1;

        Leave::create([
            'user_id' => auth()->id(),
            'leave_type' => $validated['leave_type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'total_days' => $totalDays,
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return redirect()->route('employee.leaves.index')
            ->with('success', 'Leave request submitted successfully. Waiting for approval.');
    }

    /**
     * Display the specified leave request
     */
    public function show(Leave $leave)
    {
        // Ensure leave belongs to logged-in employee
        if ($leave->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $leave->load('approver');
        return view('employee.leaves.show', compact('leave'));
    }

    /**
     * Cancel leave request (only if pending)
     */
    public function destroy(Leave $leave)
    {
        // Ensure leave belongs to logged-in employee
        if ($leave->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Only pending leaves can be cancelled
        if ($leave->status !== 'pending') {
            return redirect()->route('employee.leaves.index')
                ->with('error', 'Cannot cancel this leave request.');
        }

        $leave->delete();

        return redirect()->route('employee.leaves.index')
            ->with('success', 'Leave request cancelled successfully.');
    }
}
