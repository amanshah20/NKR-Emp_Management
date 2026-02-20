@extends('layouts.app')

@section('title', 'Apply for Leave')

@section('content')
<div class="page-header">
    <h1>Apply for Leave</h1>
    <a href="{{ route('employee.leaves.index') }}" class="btn btn-secondary">Back to Leaves</a>
</div>

<div class="form-container">
    <form action="{{ route('employee.leaves.store') }}" method="POST" class="form">
        @csrf

        <div class="form-group">
            <label for="leave_type">Leave Type *</label>
            <select id="leave_type" name="leave_type" class="form-control" required>
                <option value="">Select Leave Type</option>
                <option value="casual" {{ old('leave_type') == 'casual' ? 'selected' : '' }}>Casual Leave</option>
                <option value="sick" {{ old('leave_type') == 'sick' ? 'selected' : '' }}>Sick Leave</option>
                <option value="earned" {{ old('leave_type') == 'earned' ? 'selected' : '' }}>Earned Leave</option>
                <option value="maternity" {{ old('leave_type') == 'maternity' ? 'selected' : '' }}>Maternity Leave</option>
                <option value="paternity" {{ old('leave_type') == 'paternity' ? 'selected' : '' }}>Paternity Leave</option>
                <option value="unpaid" {{ old('leave_type') == 'unpaid' ? 'selected' : '' }}>Unpaid Leave</option>
            </select>
            @error('leave_type')<span class="error-message">{{ $message }}</span>@enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="start_date">Start Date *</label>
                <input type="date" id="start_date" name="start_date" class="form-control" value="{{ old('start_date') }}" min="{{ date('Y-m-d') }}" required>
                @error('start_date')<span class="error-message">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="end_date">End Date *</label>
                <input type="date" id="end_date" name="end_date" class="form-control" value="{{ old('end_date') }}" min="{{ date('Y-m-d') }}" required>
                @error('end_date')<span class="error-message">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-group">
            <label for="reason">Reason *</label>
            <textarea id="reason" name="reason" class="form-control" rows="4" required>{{ old('reason') }}</textarea>
            @error('reason')<span class="error-message">{{ $message }}</span>@enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Submit Leave Request</button>
            <a href="{{ route('employee.leaves.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
