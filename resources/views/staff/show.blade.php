@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Staff Profile</h2>
            <p class="text-muted mb-0">View staff member information and employment details.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>

            <a href="{{ route('staff.edit', $staffMember) }}" class="btn btn-primary">
                <i class="bi bi-pencil me-1"></i> Edit Profile
            </a>
        </div>
    </div>

    {{-- Success and Error Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- Staff Identity Card --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body text-center py-4">

                    @if($staffMember->photo_path)
                        <img
                            src="{{ asset('storage/' . $staffMember->photo_path) }}"
                            alt="{{ $staffMember->name }}"
                            class="rounded-circle mb-3 border"
                            style="width:150px;height:150px;object-fit:cover;"
                        >
                    @else
                        <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center mx-auto mb-3 fw-bold"
                            style="width:150px;height:150px;font-size:55px;">
                            {{ strtoupper(substr($staffMember->name, 0, 1)) }}
                        </div>
                    @endif

                    <h4 class="fw-bold mb-1">{{ $staffMember->name }}</h4>

                    <p class="text-muted mb-2">
                        {{ $staffMember->designation }}
                    </p>

                    @if($staffMember->status === 'active')
                        <span class="badge bg-success-subtle text-success px-3 py-2">
                            Active Employee
                        </span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary px-3 py-2">
                            Inactive Employee
                        </span>
                    @endif

                    <hr>

                    <div class="text-start">
                        <div class="mb-3">
                            <small class="text-muted d-block">Employee Code</small>
                            <strong>{{ $staffMember->employee_code }}</strong>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block">Email Address</small>
                            <strong>{{ $staffMember->email }}</strong>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block">Phone Number</small>
                            <strong>{{ $staffMember->phone ?: 'Not provided' }}</strong>
                        </div>

                        <div>
                            <small class="text-muted d-block">Department</small>
                            <strong>{{ $staffMember->department }}</strong>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Account Information --}}
            <div class="card border-0 shadow-sm rounded-3 mt-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Employee Account</h6>
                </div>

                <div class="card-body">
                    @if($staffMember->user)
                        <div class="text-success fw-semibold mb-1">
                            <i class="bi bi-check-circle me-1"></i> Account Linked
                        </div>
                        <div class="small text-muted">
                            {{ $staffMember->user->email }}
                        </div>
                    @else
                        <div class="text-muted fw-semibold">
                            <i class="bi bi-person-x me-1"></i> No login account linked
                        </div>
                        <small class="text-muted">
                            An administrator can manage employee accounts through Employee Accounts.
                        </small>
                    @endif
                </div>
            </div>
        </div>

        {{-- Staff Details --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-person-vcard me-2 text-primary"></i>
                        Employment Information
                    </h5>
                </div>

                <div class="card-body">
                    <div class="row g-4">

                        <div class="col-md-6">
                            <small class="text-muted d-block">Full Name</small>
                            <strong>{{ $staffMember->name }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Employee Code</small>
                            <strong>{{ $staffMember->employee_code }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Department</small>
                            <strong>{{ $staffMember->department }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Designation</small>
                            <strong>{{ $staffMember->designation }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Joining Date</small>
                            <strong>
                                {{ $staffMember->joining_date?->format('d F Y') ?? 'Not provided' }}
                            </strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Employment Status</small>
                            <strong>{{ ucfirst($staffMember->status) }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Email Address</small>
                            <strong>{{ $staffMember->email }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Phone Number</small>
                            <strong>{{ $staffMember->phone ?: 'Not provided' }}</strong>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Attendance Summary --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-calendar-check me-2 text-primary"></i>
                        Attendance Overview
                    </h5>
                </div>

                <div class="card-body">
                    <h3 class="fw-bold mb-1">
                        {{ $staffMember->attendanceRecords->count() }}
                    </h3>
                    <p class="text-muted mb-0">
                        Attendance records currently associated with this staff member.
                    </p>
                </div>
            </div>

            {{-- Leave Summary --}}
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-calendar-minus me-2 text-primary"></i>
                        Leave Overview
                    </h5>
                </div>

                <div class="card-body">
                    <h3 class="fw-bold mb-1">
                        {{ $staffMember->attendanceLeaves->count() }}
                    </h3>
                    <p class="text-muted mb-0">
                        Leave applications currently associated with this staff member.
                    </p>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
