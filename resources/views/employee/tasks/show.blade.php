@extends('layouts.app')

@section('title', 'Task Details')

@section('content')
<div class="page-header">
    <h1>Task Details</h1>
    <a href="{{ route('employee.tasks.index') }}" class="btn btn-secondary">Back to Tasks</a>
</div>

<div class="detail-card">
    <div class="detail-row">
        <strong>Title:</strong>
        <span>{{ $task->title }}</span>
    </div>

    <div class="detail-row">
        <strong>Description:</strong>
        <div>{{ $task->description ?? 'No description provided' }}</div>
    </div>

    <div class="detail-row">
        <strong>Priority:</strong>
        <span class="badge badge-{{ $task->priority_color }}">{{ ucfirst($task->priority) }}</span>
    </div>

    <div class="detail-row">
        <strong>Deadline:</strong>
        <span>{{ $task->deadline ? \Carbon\Carbon::parse($task->deadline)->format('d M Y') : 'N/A' }}</span>
    </div>

    <div class="detail-row">
        <strong>Current Status:</strong>
        <span class="badge badge-{{ $task->status_color }}">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span>
    </div>

    <div class="detail-row">
        <strong>Assigned By:</strong>
        <span>{{ $task->assignedBy->name }}</span>
    </div>

    <div class="detail-row">
        <strong>Created At:</strong>
        <span>{{ $task->created_at->format('d M Y, h:i A') }}</span>
    </div>

    @if($task->remarks)
    <div class="detail-row">
        <strong>Your Remarks:</strong>
        <div>{{ $task->remarks }}</div>
    </div>
    @endif
</div>

@if($task->status !== 'completed' && $task->status !== 'cancelled')
<div class="form-container">
    <h3>Update Task Status</h3>
    <form action="{{ route('employee.tasks.update-status', $task) }}" method="POST" class="form">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="status">Status *</label>
            <select id="status" name="status" class="form-control" required>
                <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
        </div>

        <div class="form-group">
            <label for="remarks">Remarks</label>
            <textarea id="remarks" name="remarks" class="form-control" rows="3">{{ old('remarks', $task->remarks) }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Status</button>
        </div>
    </form>
</div>
@endif
@endsection
