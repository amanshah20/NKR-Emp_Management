@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')
<div class="page-header">
    <h1>My Tasks</h1>
</div>

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Priority</th>
                <th>Deadline</th>
                <th>Status</th>
                <th>Assigned By</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tasks as $task)
            <tr class="{{ $task->isOverdue() ? 'overdue' : '' }}">
                <td>{{ $task->title }}</td>
                <td><span class="badge badge-{{ $task->priority_color }}">{{ ucfirst($task->priority) }}</span></td>
                <td>
                    {{ $task->deadline ? \Carbon\Carbon::parse($task->deadline)->format('d M Y') : 'N/A' }}
                    @if($task->isOverdue())
                        <span class="badge badge-danger">Overdue</span>
                    @endif
                </td>
                <td><span class="badge badge-{{ $task->status_color }}">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span></td>
                <td>{{ $task->assignedBy->name }}</td>
                <td>
                    <a href="{{ route('employee.tasks.show', $task) }}" class="btn btn-sm btn-info">View Details</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">No tasks assigned</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination-container">
    {{ $tasks->links() }}
</div>
@endsection
