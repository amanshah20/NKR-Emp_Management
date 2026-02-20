@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="dashboard-header">
    <h1>Admin Dashboard</h1>
    <p>Welcome back, {{ auth()->user()->name }}</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">
            <span>👥</span>
        </div>
        <div class="stat-details">
            <h3>{{ $totalEmployees }}</h3>
            <p>Total Employees</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">
            <span>✓</span>
        </div>
        <div class="stat-details">
            <h3>{{ $presentToday }}</h3>
            <p>Present Today</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">
            <span>📋</span>
        </div>
        <div class="stat-details">
            <h3>{{ $pendingTasks }}</h3>
            <p>Pending Tasks</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple">
            <span>🏖️</span>
        </div>
        <div class="stat-details">
            <h3>{{ $pendingLeaves }}</h3>
            <p>Pending Leave Requests</p>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="dashboard-section">
        <div class="section-header">
            <h2>Pending Leave Requests</h2>
            <a href="{{ route('admin.leaves.index') }}" class="btn btn-sm">View All</a>
        </div>
        <div class="table-container">
            @if($recentLeaves->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Type</th>
                            <th>Duration</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentLeaves as $leave)
                        <tr>
                            <td>{{ $leave->user->name }}</td>
                            <td><span class="badge badge-info">{{ $leave->leave_type_name }}</span></td>
                            <td>{{ $leave->start_date->format('d M') }} - {{ $leave->end_date->format('d M') }}</td>
                            <td>
                                <a href="{{ route('admin.leaves.show', $leave) }}" class="btn btn-sm btn-primary">Review</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-center text-muted">No pending leave requests</p>
            @endif
        </div>
    </div>

    <div class="dashboard-section">
        <div class="section-header">
            <h2>Upcoming Task Deadlines</h2>
            <a href="{{ route('admin.tasks.index') }}" class="btn btn-sm">View All</a>
        </div>
        <div class="table-container">
            @if($upcomingDeadlines->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Assigned To</th>
                            <th>Deadline</th>
                            <th>Priority</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($upcomingDeadlines as $task)
                        <tr>
                            <td>{{ $task->title }}</td>
                            <td>{{ $task->assignedTo->name }}</td>
                            <td>{{ $task->deadline ? \Carbon\Carbon::parse($task->deadline)->format('d M Y') : 'N/A' }}</td>
                            <td><span class="badge badge-{{ $task->priority_color }}">{{ ucfirst($task->priority) }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-center text-muted">No upcoming deadlines</p>
            @endif
        </div>
    </div>
</div>

<div class="dashboard-section">
    <div class="section-header">
        <h2>Monthly Attendance Summary</h2>
        <a href="{{ route('admin.attendance.monthly') }}" class="btn btn-sm">View Report</a>
    </div>
    <div class="stats-row">
        <div class="mini-stat">
            <h4>{{ $monthlyAttendance['present'] ?? 0 }}</h4>
            <p>Present</p>
        </div>
        <div class="mini-stat">
            <h4>{{ $monthlyAttendance['absent'] ?? 0 }}</h4>
            <p>Absent</p>
        </div>
        <div class="mini-stat">
            <h4>{{ $monthlyAttendance['half_day'] ?? 0 }}</h4>
            <p>Half Day</p>
        </div>
        <div class="mini-stat">
            <h4>{{ $monthlyAttendance['late'] ?? 0 }}</h4>
            <p>Late</p>
        </div>
    </div>
</div>
@endsection
