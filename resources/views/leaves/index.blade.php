@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Leave Management</h2>
            <p class="text-muted mb-0">
                Manage employee leave applications and approvals.
            </p>
        </div>

        <a href="{{ route('leaves.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Apply for Leave
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Applications</div>
                    <h3 class="fw-bold">{{ $totalLeaves }}</h3>
                    <i class="bi bi-calendar-week text-primary fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Pending</div>
                    <h3 class="fw-bold text-warning">{{ $pendingLeaves }}</h3>
                    <i class="bi bi-hourglass-split text-warning fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Approved</div>
                    <h3 class="fw-bold text-success">{{ $approvedLeaves }}</h3>
                    <i class="bi bi-check-circle text-success fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Rejected</div>
                    <h3 class="fw-bold text-danger">{{ $rejectedLeaves }}</h3>
                    <i class="bi bi-x-circle text-danger fs-4"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Search and Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('leaves.index') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-5">
                        <label class="form-label">Search Employee</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Enter employee name..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Employee Type</label>
                        <select name="employee_type" class="form-select">
                            <option value="">All Employees</option>
                            <option value="instructor" {{ request('employee_type') === 'instructor' ? 'selected' : '' }}>
                                Instructor
                            </option>
                            <option value="staff" {{ request('employee_type') === 'staff' ? 'selected' : '' }}>
                                Staff
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>
                            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>
                                Approved
                            </option>
                            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>
                                Rejected
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Search
                        </button>

                        <a href="{{ route('leaves.index') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Applications Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Leave Applications Register</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Employee</th>
                            <th>Leave Type</th>
                            <th>Duration</th>
                            <th style="min-width: 280px;">Reason</th>
                            <th>Status</th>
                            <th>Decision</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($leaves as $leave)

                            @php
                                $employee = $leave->instructor ?? $leave->staffMember;
                                $employeeType = $leave->instructor ? 'Instructor' : 'Staff';
                                $days = $leave->start_date->diffInDays($leave->end_date) + 1;
                            @endphp

                            <tr>

                                {{-- Employee --}}
                                <td>
                                    <div class="fw-semibold">
                                        {{ $employee?->name ?? 'Employee unavailable' }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $employeeType }}
                                    </small>
                                </td>

                                {{-- Leave Type --}}
                                <td>
                                    {{ ucfirst($leave->leave_type) }}
                                </td>

                                {{-- Duration --}}
                                <td>
                                    {{ $leave->start_date->format('d M Y') }}

                                    <small class="d-block text-muted">
                                        to {{ $leave->end_date->format('d M Y') }}
                                        ({{ $days }} days)
                                    </small>
                                </td>

                                {{-- Complete Leave Reason --}}
                                <td style="
                                    min-width: 280px;
                                    max-width: 420px;
                                    white-space: normal;
                                    overflow-wrap: anywhere;
                                    word-break: break-word;
                                ">
                                    {{ $leave->reason }}
                                </td>

                                {{-- Status --}}
                                <td>
                                    @if($leave->status === 'approved')
                                        <span class="badge bg-success">
                                            Approved
                                        </span>
                                    @elseif($leave->status === 'rejected')
                                        <span class="badge bg-danger">
                                            Rejected
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>
                                    @endif
                                </td>

                                {{-- Decision --}}
                                <td>
                                    @if($leave->approvedBy)

                                        <div class="small fw-semibold">
                                            {{ $leave->approvedBy->name }}
                                        </div>

                                        <small class="text-muted">
                                            {{ $leave->approved_at?->format('d M Y') }}
                                        </small>

                                        @if($leave->decision_notes)
                                            <small class="d-block text-muted mt-1">
                                                {{ $leave->decision_notes }}
                                            </small>
                                        @endif

                                    @else
                                        <small class="text-muted">
                                            Not reviewed
                                        </small>
                                    @endif
                                </td>

                                {{-- Actions --}}
                                <td style="min-width: 170px;">

                                    @if($leave->status === 'pending')

                                        {{-- Approve --}}
                                        <form method="POST"
                                              action="{{ route('leaves.approve', $leave) }}"
                                              class="mb-2">

                                            @csrf
                                            @method('PATCH')

                                            <input type="text"
                                                   name="decision_notes"
                                                   class="form-control form-control-sm mb-1"
                                                   placeholder="Optional approval note">

                                            <button type="submit"
                                                    class="btn btn-sm btn-success w-100">
                                                <i class="bi bi-check-circle"></i>
                                                Approve
                                            </button>
                                        </form>

                                        {{-- Reject --}}
                                        <form method="POST"
                                              action="{{ route('leaves.reject', $leave) }}"
                                              onsubmit="return confirm('Are you sure you want to reject this request?');">

                                            @csrf
                                            @method('PATCH')

                                            <input type="text"
                                                   name="decision_notes"
                                                   class="form-control form-control-sm mb-1"
                                                   placeholder="Reason for rejection"
                                                   required>

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger w-100">
                                                <i class="bi bi-x-circle"></i>
                                                Reject
                                            </button>
                                        </form>

                                    @else

                                        <small class="text-muted">
                                            Decision recorded
                                        </small>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-calendar-x fs-1 text-muted"></i>

                                    <h6 class="mt-3">
                                        No Leave Applications Found
                                    </h6>

                                    <p class="text-muted mb-0">
                                        Leave applications will appear here.
                                    </p>
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $leaves->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
