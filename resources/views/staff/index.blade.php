@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Staff Management</h2>
            <p class="text-muted mb-0">Manage your organization's staff members and employee records.</p>
        </div>

        <a href="{{ route('staff.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i> Add Staff Member
        </a>
    </div>

    {{-- Summary --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body">
                    <div class="text-muted small">Total Staff Members</div>
                    <h3 class="fw-bold mb-0">{{ $staffMembers->total() }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body">
                    <div class="text-muted small">Departments</div>
                    <h3 class="fw-bold mb-0">{{ $departments->count() }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body">
                    <div class="text-muted small">Active Staff on This Page</div>
                    <h3 class="fw-bold mb-0">
                        {{ $staffMembers->where('status', 'active')->count() }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Search and Filters --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('staff.index') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Search Staff</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Name, email or employee code"
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Department</label>
                        <select name="department" class="form-select">
                            <option value="">All Departments</option>
                            @foreach($departments as $department)
                                <option value="{{ $department }}"
                                    {{ request('department') == $department ? 'selected' : '' }}>
                                    {{ $department }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Search
                        </button>
                        <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Staff Table --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Staff Directory</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Staff Member</th>
                            <th>Employee Code</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Joining Date</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($staffMembers as $staff)
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center gap-2">

                                        @if($staff->photo_path)
                                            <img
                                                src="{{ asset('storage/' . $staff->photo_path) }}"
                                                alt="{{ $staff->name }}"
                                                class="rounded-circle"
                                                style="width:42px;height:42px;object-fit:cover;"
                                            >
                                        @else
                                            <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold"
                                                style="width:42px;height:42px;">
                                                {{ strtoupper(substr($staff->name, 0, 1)) }}
                                            </div>
                                        @endif

                                        <div>
                                            <div class="fw-semibold">{{ $staff->name }}</div>
                                            <small class="text-muted">{{ $staff->email }}</small>
                                        </div>

                                    </div>
                                </td>

                                <td>{{ $staff->employee_code }}</td>
                                <td>{{ $staff->department }}</td>
                                <td>{{ $staff->designation }}</td>

                                <td>
                                    {{ $staff->joining_date?->format('d M Y') ?? '—' }}
                                </td>

                                <td>
                                    @if($staff->status === 'active')
                                        <span class="badge bg-success-subtle text-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">

                                        <a href="{{ route('staff.show', $staff) }}"
                                            class="btn btn-sm btn-outline-primary"
                                            title="View Profile">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('staff.edit', $staff) }}"
                                            class="btn btn-sm btn-outline-warning"
                                            title="Edit Staff">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('staff.destroy', $staff) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this staff member?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Delete Staff">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-people text-muted fs-1"></i>
                                    <h6 class="fw-bold mt-3">No Staff Members Found</h6>
                                    <p class="text-muted mb-3">
                                        Add your first staff member to get started.
                                    </p>
                                    <a href="{{ route('staff.create') }}" class="btn btn-primary btn-sm">
                                        Add Staff Member
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

        @if($staffMembers->hasPages())
            <div class="card-footer bg-white">
                {{ $staffMembers->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
