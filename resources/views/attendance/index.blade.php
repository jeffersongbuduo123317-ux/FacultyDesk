@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Attendance Management</h2>
            <p class="text-muted mb-0">Monitor attendance for instructors and staff members.</p>
        </div>

        <a href="{{ route('attendance.create') }}" class="btn btn-primary">
            <i class="bi bi-calendar-plus me-1"></i> Record Attendance
        </a>
    </div>

    {{-- Attendance Summary --}}
    <div class="row g-3 mb-4">
        @foreach([
            'present' => ['Present', 'success'],
            'absent' => ['Absent', 'danger'],
            'late' => ['Late', 'warning'],
            'half_day' => ['Half Day', 'info']
        ] as $status => $details)

            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body">
                        <div class="text-muted small">{{ $details[0] }} Records</div>
                        <h3 class="fw-bold mb-0">
                            {{ \App\Models\AttendanceRecord::where('status', $status)->count() }}
                        </h3>
                    </div>
                </div>
            </div>

        @endforeach
    </div>

    {{-- Search and Filters --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('attendance.index') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Search Employee</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Enter employee name">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Attendance Date</label>
                        <input type="date"
                               name="date"
                               class="form-control"
                               value="{{ request('date') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Employee Type</label>
                        <select name="employee_type" class="form-select">
                            <option value="">All Employees</option>
                            <option value="instructor" {{ request('employee_type') == 'instructor' ? 'selected' : '' }}>
                                Instructors
                            </option>
                            <option value="staff" {{ request('employee_type') == 'staff' ? 'selected' : '' }}>
                                Staff
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Present</option>
                            <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                            <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>Late</option>
                            <option value="half_day" {{ request('status') == 'half_day' ? 'selected' : '' }}>Half Day</option>
                        </select>
                    </div>

                    <div class="col-md-1">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Attendance Table --}}
    <div class="card border-0 shadow-sm rounded-3">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Attendance Records</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Employee</th>
                            <th>Employee Type</th>
                            <th>Date</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Status</th>
                            <th>Recorded By</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($attendanceRecords as $record)

                            @php
                                $employee = $record->instructor ?? $record->staffMember;

                                $statusColors = [
                                    'present' => 'success',
                                    'absent' => 'danger',
                                    'late' => 'warning',
                                    'half_day' => 'info',
                                ];
                            @endphp

                            <tr>

                                <td class="ps-3">
                                    <strong>{{ $employee?->name ?? 'Unknown Employee' }}</strong>
                                </td>

                                <td>
                                    {{ $record->instructor_id ? 'Instructor' : 'Staff' }}
                                </td>

                                <td>
                                    {{ $record->attendance_date?->format('d M Y') }}
                                </td>

                                <td>{{ $record->check_in ?: '—' }}</td>

                                <td>{{ $record->check_out ?: '—' }}</td>

                                <td>
                                    <span class="badge bg-{{ $statusColors[$record->status] ?? 'secondary' }}-subtle text-{{ $statusColors[$record->status] ?? 'secondary' }}">
                                        {{ ucfirst(str_replace('_', ' ', $record->status)) }}
                                    </span>
                                </td>

                                <td>{{ $record->recordedBy?->name ?? 'System' }}</td>

                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">

                                        <a href="{{ route('attendance.edit', $record) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit Attendance">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('attendance.destroy', $record) }}"
                                              method="POST"
                                              onsubmit="return confirm('Delete this attendance record?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Delete Attendance">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-calendar-check text-muted fs-1"></i>
                                    <h6 class="fw-bold mt-3">No Attendance Records Found</h6>
                                    <p class="text-muted mb-3">
                                        Start recording attendance for your instructors and staff.
                                    </p>

                                    <a href="{{ route('attendance.create') }}"
                                       class="btn btn-primary btn-sm">
                                        Record Attendance
                                    </a>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

        @if($attendanceRecords->hasPages())
            <div class="card-footer bg-white">
                {{ $attendanceRecords->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
