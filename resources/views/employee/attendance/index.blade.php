@extends('layouts.app')

@section('title', 'My Attendance')

@section('content')
<div class="page-header">
    <h1>My Attendance History</h1>
</div>

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Total Hours</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $attendance)
            <tr>
                <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d M Y') }}</td>
                <td>
                    @if($attendance->check_in)
                        {{ date('h:i A', strtotime($attendance->check_in)) }}
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    @if($attendance->check_out)
                        {{ date('h:i A', strtotime($attendance->check_out)) }}
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    @if($attendance->total_hours)
                        {{ $attendance->total_hours }}
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    <span class="badge badge-{{ $attendance->status == 'present' ? 'success' : ($attendance->status == 'absent' ? 'danger' : 'warning') }}">
                        {{ ucfirst(str_replace('_', ' ', $attendance->status)) }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">No attendance records found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination-container">
    {{ $attendances->links() }}
</div>
@endsection
