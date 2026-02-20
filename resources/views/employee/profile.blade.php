@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="page-header">
    <h1>My Profile</h1>
</div>

<div class="detail-card">
    <h3>Personal Information</h3>
    
    <div class="detail-row">
        <strong>Full Name:</strong>
        <span>{{ $user->name }}</span>
    </div>

    <div class="detail-row">
        <strong>Email:</strong>
        <span>{{ $user->email }}</span>
    </div>

    @if($employee)
    <div class="detail-row">
        <strong>Employee ID:</strong>
        <span>{{ $employee->employee_id }}</span>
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
        <span>{{ $employee->gender ? ucfirst($employee->gender) : 'N/A' }}</span>
    </div>

    <div class="detail-row">
        <strong>Address:</strong>
        <div>{{ $employee->address ?? 'N/A' }}</div>
    </div>

    <h3 style="margin-top: 2rem;">Employment Details</h3>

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
        <strong>Emergency Contact:</strong>
        <span>{{ $employee->emergency_contact ?? 'N/A' }}</span>
    </div>

    <div class="detail-row">
        <strong>Account Status:</strong>
        <span>
            @if($user->is_active)
                <span class="badge badge-success">Active</span>
            @else
                <span class="badge badge-danger">Inactive</span>
            @endif
        </span>
    </div>
    @else
    <p class="text-center text-muted">Employee details not available</p>
    @endif
</div>
@endsection
