@extends('layouts.app')

@section('title', 'Task Details')

@section('content')
<div class="container">
    <div class="page-header">
        <h1>Task Details</h1>
        <div class="btn-group">
            <a href="{{ route('admin.tasks.index') }}" class="btn btn-secondary">Back to Tasks</a>
            <a href="{{ route('admin.tasks.edit', $task) }}" class="btn btn-warning">Edit Task</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="detail-row">
                <div class="detail-label">Task ID:</div>
                <div class="detail-value">{{ $task->id }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Title:</div>
                <div class="detail-value">{{ $task->title }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Description:</div>
                <div class="detail-value">{{ $task->description }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Assigned To:</div>
                <div class="detail-value">
                    {{ $task->user->employee->first_name }} {{ $task->user->employee->last_name }}
                    ({{ $task->user->email }})
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Priority:</div>
                <div class="detail-value">
                    <span class="badge badge-{{ $task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning' : 'info') }}">
                        {{ ucfirst($task->priority) }}
                    </span>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Status:</div>
                <div class="detail-value">
                    <span class="badge badge-{{ $task->status === 'completed' ? 'success' : ($task->status === 'in_progress' ? 'primary' : 'secondary') }}">
                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                    </span>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Due Date:</div>
                <div class="detail-value">{{ \Carbon\Carbon::parse($task->due_date)->format('F d, Y') }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Created:</div>
                <div class="detail-value">{{ $task->created_at->format('F d, Y h:i A') }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Last Updated:</div>
                <div class="detail-value">{{ $task->updated_at->format('F d, Y h:i A') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
