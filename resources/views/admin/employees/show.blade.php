@extends('layouts.app')

@section('title', 'Employee Details')

@section('content')
<div class="page-header">
    <h1>Employee Details</h1>
    <div>
        <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">Back to List</a>
        <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-warning">Edit</a>
        <form action="{{ route('admin.employees.reset-password', $employee) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to reset this employee\'s password?');">
            @csrf
            <button type="submit" class="btn btn-primary">Reset Password</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Personal Information</h2>
    </div>
    <div class="card-body">
        <div class="detail-row">
            <strong>Employee ID:</strong>
            <span>{{ $employee->employee_id }}</span>
        </div>
        <div class="detail-row">
            <strong>Full Name:</strong>
            <span>{{ $employee->user->name }}</span>
        </div>
        <div class="detail-row">
            <strong>Email:</strong>
            <span>{{ $employee->user->email }}</span>
        </div>
        <div class="detail-row">
            <strong>Phone:</strong>
            <span>{{ $employee->phone ?? 'N/A' }}</span>
        </div>
        <div class="detail-row">
            <strong>Date of Birth:</strong>
            <span>{{ $employee->date_of_birth ? \Carbon\Carbon::parse($employee->date_of_birth)->format('d M Y') : 'N/A' }}</span>
        </div>
        <div class="detail-row">
            <strong>Gender:</strong>
            <span>{{ ucfirst($employee->gender ?? 'N/A') }}</span>
        </div>
        <div class="detail-row">
            <strong>Address:</strong>
            <span>{{ $employee->address ?? 'N/A' }}</span>
        </div>
        <div class="detail-row">
            <strong>Emergency Contact:</strong>
            <span>{{ $employee->emergency_contact ?? 'N/A' }}</span>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Employment Information</h2>
    </div>
    <div class="card-body">
        <div class="detail-row">
            <strong>Department:</strong>
            <span>{{ $employee->department }}</span>
        </div>
        <div class="detail-row">
            <strong>Designation:</strong>
            <span>{{ $employee->designation }}</span>
        </div>
        <div class="detail-row">
            <strong>Joining Date:</strong>
            <span>{{ $employee->joining_date ? \Carbon\Carbon::parse($employee->joining_date)->format('d M Y') : 'N/A' }}</span>
        </div>
        <div class="detail-row">
            <strong>Experience:</strong>
            <span>{{ $employee->experience }} years</span>
        </div>
        <div class="detail-row">
            <strong>Salary:</strong>
            <span>₹{{ number_format($employee->salary, 2) }}</span>
        </div>
        <div class="detail-row">
            <strong>Status:</strong>
            @if($employee->user->is_active)
                <span class="badge badge-success">Active</span>
            @else
                <span class="badge badge-danger">Inactive</span>
            @endif
        </div>
        <div class="detail-row">
            <strong>Last Login:</strong>
            <span>{{ $employee->user->last_login_at ? \Carbon\Carbon::parse($employee->user->last_login_at)->format('d M Y, h:i A') : 'Never' }}</span>
        </div>
    </div>
</div>

<div class="stats-row">
    <div class="stat-card">
        <h3>Total Attendance</h3>
        <p class="stat-number">{{ $totalAttendance }}</p>
    </div>
    <div class="stat-card">
        <h3>Total Tasks</h3>
        <p class="stat-number">{{ $totalTasks }}</p>
    </div>
    <div class="stat-card">
        <h3>Completed Tasks</h3>
        <p class="stat-number">{{ $completedTasks }}</p>
    </div>
    <div class="stat-card">
        <h3>Approved Leaves</h3>
        <p class="stat-number">{{ $totalLeaves }}</p>
    </div>
</div>
@endsection
