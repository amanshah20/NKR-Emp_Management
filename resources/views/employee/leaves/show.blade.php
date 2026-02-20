@extends('layouts.app')

@section('title', 'Leave Details')

@section('content')
<div class="page-header">
    <h1>Leave Request Details</h1>
    <a href="{{ route('employee.leaves.index') }}" class="btn btn-secondary">Back to Leaves</a>
</div>

<div class="detail-card">
    <div class="detail-row">
        <strong>Leave Type:</strong>
        <span class="badge badge-info">{{ $leave->leave_type_name }}</span>
    </div>

    <div class="detail-row">
        <strong>Start Date:</strong>
        <span>{{ \Carbon\Carbon::parse($leave->start_date)->format('d M Y') }}</span>
    </div>

    <div class="detail-row">
        <strong>End Date:</strong>
        <span>{{ \Carbon\Carbon::parse($leave->end_date)->format('d M Y') }}</span>
    </div>

    <div class="detail-row">
        <strong>Total Days:</strong>
        <span>{{ $leave->total_days }}</span>
    </div>

    <div class="detail-row">
        <strong>Reason:</strong>
        <div>{{ $leave->reason }}</div>
    </div>

    <div class="detail-row">
        <strong>Status:</strong>
        <span class="badge badge-{{ $leave->status_color }}">{{ ucfirst($leave->status) }}</span>
    </div>

    <div class="detail-row">
        <strong>Applied On:</strong>
        <span>{{ $leave->created_at->format('d M Y, h:i A') }}</span>
    </div>

    @if($leave->status !== 'pending')
    <div class="detail-row">
        <strong>Reviewed By:</strong>
        <span>{{ $leave->approver ? $leave->approver->name : 'N/A' }}</span>
    </div>

    <div class="detail-row">
        <strong>Reviewed On:</strong>
        <span>{{ $leave->approved_at ? $leave->approved_at->format('d M Y, h:i A') : 'N/A' }}</span>
    </div>

    @if($leave->admin_remarks)
    <div class="detail-row">
        <strong>Admin Remarks:</strong>
        <div>{{ $leave->admin_remarks }}</div>
    </div>
    @endif
    @endif
</div>

@if($leave->status === 'pending')
<div class="form-container">
    <p class="text-muted">This leave request is pending approval from admin.</p>
    <form action="{{ route('employee.leaves.destroy', $leave) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this leave request?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Cancel Leave Request</button>
    </form>
</div>
@endif
@endsection
