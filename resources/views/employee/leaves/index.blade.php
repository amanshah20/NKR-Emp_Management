@extends('layouts.app')

@section('title', 'My Leaves')

@section('content')
<div class="page-header">
    <h1>My Leave Requests</h1>
    <a href="{{ route('employee.leaves.create') }}" class="btn btn-primary">Apply for Leave</a>
</div>

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>Type</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Days</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($leaves as $leave)
            <tr>
                <td><span class="badge badge-info">{{ $leave->leave_type_name }}</span></td>
                <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d M Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($leave->end_date)->format('d M Y') }}</td>
                <td>{{ $leave->total_days }}</td>
                <td><span class="badge badge-{{ $leave->status_color }}">{{ ucfirst($leave->status) }}</span></td>
                <td class="action-buttons">
                    <a href="{{ route('employee.leaves.show', $leave) }}" class="btn btn-sm btn-info">View</a>
                    @if($leave->status === 'pending')
                        <form action="{{ route('employee.leaves.destroy', $leave) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to cancel this leave request?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Cancel</button>
                        </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">No leave requests found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination-container">
    {{ $leaves->links() }}
</div>
@endsection
