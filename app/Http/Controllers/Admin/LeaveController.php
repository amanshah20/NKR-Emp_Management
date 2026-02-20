<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Leave;

class LeaveController extends Controller
{
    /**
     * Display a listing of leave requests
     */
    public function index(Request $request)
    {
        $query = Leave::with('user', 'approver');

        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        $leaves = $query->latest()->paginate(15);

        return view('admin.leaves.index', compact('leaves'));
    }

    /**
     * Display the specified leave request
     */
    public function show(Leave $leave)
    {
        $leave->load('user.employee', 'approver');
        return view('admin.leaves.show', compact('leave'));
    }

    /**
     * Approve leave request
     */
    public function approve(Request $request, Leave $leave)
    {
        $validated = $request->validate([
            'admin_remarks' => 'nullable|string|max:500',
        ]);

        $leave->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'admin_remarks' => $validated['admin_remarks'] ?? null,
        ]);

        return redirect()->route('admin.leaves.index')
            ->with('success', 'Leave request approved successfully.');
    }

    /**
     * Reject leave request
     */
    public function reject(Request $request, Leave $leave)
    {
        $validated = $request->validate([
            'admin_remarks' => 'nullable|string|max:500',
        ]);

        $leave->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'admin_remarks' => $validated['admin_remarks'] ?? null,
        ]);

        return redirect()->route('admin.leaves.index')
            ->with('success', 'Leave request rejected.');
    }
}
