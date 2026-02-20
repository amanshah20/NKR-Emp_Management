@extends('layouts.app')

@section('title', 'Employee Dashboard')

@section('content')
<div class="dashboard-header">
    <h1>Employee Dashboard</h1>
    <p>Welcome back, {{ auth()->user()->name }}</p>
</div>

<div class="attendance-section">
    @if($todayAttendance)
        <div class="attendance-card checked-in">
            <h3>Today's Attendance</h3>
            <p>Check-in: <strong>{{ \Carbon\Carbon::parse($todayAttendance->check_in)->format('h:i A') }}</strong></p>
            @if($todayAttendance->check_out)
                <p>Check-out: <strong>{{ \Carbon\Carbon::parse($todayAttendance->check_out)->format('h:i A') }}</strong></p>
                <p class="text-success">You have checked out for today</p>
            @else
                <form action="{{ route('employee.attendance.checkout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">Check Out</button>
                </form>
            @endif
        </div>
    @else
        <div class="attendance-card">
            <h3>Mark Your Attendance</h3>
            <p>You haven't checked in today</p>
            <form action="{{ route('employee.attendance.checkin') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success">Check In</button>
            </form>
        </div>
    @endif
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">
            <span>📋</span>
        </div>
        <div class="stat-details">
            <h3>{{ $totalTasks }}</h3>
            <p>Total Tasks</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">
            <span>⏳</span>
        </div>
        <div class="stat-details">
            <h3>{{ $pendingTasks }}</h3>
            <p>Pending Tasks</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">
            <span>✓</span>
        </div>
        <div class="stat-details">
            <h3>{{ $completedTasks }}</h3>
            <p>Completed Tasks</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple">
            <span>📅</span>
        </div>
        <div class="stat-details">
            <h3>{{ $monthlyAttendance }}</h3>
            <p>Days Present (This Month)</p>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="dashboard-section">
        <div class="section-header">
            <h2>My Upcoming Tasks</h2>
            <a href="{{ route('employee.tasks.index') }}" class="btn btn-sm">View All</a>
        </div>
        <div class="table-container">
            @if($upcomingTasks->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Deadline</th>
                            <th>Priority</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($upcomingTasks as $task)
                        <tr>
                            <td>{{ $task->title }}</td>
                            <td>{{ $task->deadline ? \Carbon\Carbon::parse($task->deadline)->format('d M Y') : 'N/A' }}</td>
                            <td><span class="badge badge-{{ $task->priority_color }}">{{ ucfirst($task->priority) }}</span></td>
                            <td><span class="badge badge-{{ $task->status_color }}">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-center text-muted">No upcoming tasks</p>
            @endif
        </div>
    </div>

    <div class="dashboard-section">
        <div class="section-header">
            <h2>My Recent Leaves</h2>
            <a href="{{ route('employee.leaves.index') }}" class="btn btn-sm">View All</a>
        </div>
        <div class="table-container">
            @if($recentLeaves->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Duration</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentLeaves as $leave)
                        <tr>
                            <td>{{ $leave->leave_type_name }}</td>
                            <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d M') }} - {{ \Carbon\Carbon::parse($leave->end_date)->format('d M') }}</td>
                            <td><span class="badge badge-{{ $leave->status_color }}">{{ ucfirst($leave->status) }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-center text-muted">No leave requests</p>
            @endif
        </div>
    </div>
</div>

<div class="quick-actions">
    <h2>Quick Actions</h2>
    <div class="action-buttons">
        <a href="{{ route('employee.leaves.create') }}" class="btn btn-primary">Apply for Leave</a>
        <a href="{{ route('employee.attendance.index') }}" class="btn btn-info">View Attendance History</a>
        <a href="{{ route('employee.profile') }}" class="btn btn-secondary">View Profile</a>
    </div>
</div>
@endsection
