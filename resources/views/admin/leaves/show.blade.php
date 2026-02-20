@extends('layouts.app')

@section('title', 'Leave Request Details')

@section('content')
<div class="container">
    <div class="page-header">
        <h1>Leave Request Details</h1>
        <a href="{{ route('admin.leaves.index') }}" class="btn btn-secondary">Back to Leave Requests</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="detail-row">
                <div class="detail-label">Request ID:</div>
                <div class="detail-value">{{ $leave->id }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Employee:</div>
                <div class="detail-value">
                    {{ $leave->user->employee->first_name }} {{ $leave->user->employee->last_name }}
                    <br>
                    <small class="text-muted">{{ $leave->user->employee->position }} - {{ $leave->user->email }}</small>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Leave Type:</div>
                <div class="detail-value">
                    <span class="badge badge-info">{{ ucfirst(str_replace('_', ' ', $leave->leave_type)) }}</span>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Start Date:</div>
                <div class="detail-value">{{ \Carbon\Carbon::parse($leave->start_date)->format('F d, Y') }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">End Date:</div>
                <div class="detail-value">{{ \Carbon\Carbon::parse($leave->end_date)->format('F d, Y') }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Total Days:</div>
                <div class="detail-value">
                    {{ \Carbon\Carbon::parse($leave->start_date)->diffInDays(\Carbon\Carbon::parse($leave->end_date)) + 1 }} days
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Reason:</div>
                <div class="detail-value">{{ $leave->reason }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Status:</div>
                <div class="detail-value">
                    <span class="badge badge-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : 'warning') }}">
                        {{ ucfirst($leave->status) }}
                    </span>
                </div>
            </div>

            @if($leave->status === 'approved' || $leave->status === 'rejected')
                <div class="detail-row">
                    <div class="detail-label">{{ ucfirst($leave->status) }} At:</div>
                    <div class="detail-value">{{ $leave->updated_at->format('F d, Y h:i A') }}</div>
                </div>
            @endif

            <div class="detail-row">
                <div class="detail-label">Requested On:</div>
                <div class="detail-value">{{ $leave->created_at->format('F d, Y h:i A') }}</div>
            </div>

            @if($leave->status === 'pending')
                <div class="mt-4">
                    <form action="{{ route('admin.leaves.approve', $leave) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-success" onclick="return confirm('Approve this leave request?')">
                            Approve Leave
                        </button>
                    </form>
                    
                    <form action="{{ route('admin.leaves.reject', $leave) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Reject this leave request?')">
                            Reject Leave
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
