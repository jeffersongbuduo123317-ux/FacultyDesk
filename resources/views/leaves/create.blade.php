@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Apply for Leave</h2>
            <p class="text-muted mb-0">
                Submit a leave application for an instructor or staff member.
            </p>
        </div>

        <a href="{{ route('leaves.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Leave Register
        </a>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-9 col-xl-8">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-calendar-plus text-primary me-2"></i>
                        Leave Application Details
                    </h5>
                </div>

                <div class="card-body p-4">

                    <form method="POST" action="{{ route('leaves.store') }}">
                        @csrf

                        {{-- Employee Type --}}
                        <div class="mb-3">
                            <label for="employee_type" class="form-label fw-semibold">
                                Employee Category <span class="text-danger">*</span>
                            </label>

                            <select name="employee_type"
                                    id="employee_type"
                                    class="form-select"
                                    required>

                                <option value="">Select employee category</option>

                                <option value="instructor"
                                    {{ old('employee_type') === 'instructor' ? 'selected' : '' }}>
                                    Instructor
                                </option>

                                <option value="staff"
                                    {{ old('employee_type') === 'staff' ? 'selected' : '' }}>
                                    Administrative Staff
                                </option>
                            </select>
                        </div>

                        {{-- Employee Selection --}}
                        <div class="mb-3">
                            <label for="employee_id" class="form-label fw-semibold">
                                Select Employee <span class="text-danger">*</span>
                            </label>

                            <select name="employee_id"
                                    id="employee_id"
                                    class="form-select"
                                    required>

                                <option value="">Select an employee</option>

                                <optgroup label="Instructors">
                                    @foreach($instructors as $instructor)
                                        <option value="{{ $instructor->id }}"
                                                data-type="instructor"
                                            {{ old('employee_type') === 'instructor'
                                                && old('employee_id') == $instructor->id
                                                ? 'selected' : '' }}>
                                            {{ $instructor->name }}
                                        </option>
                                    @endforeach
                                </optgroup>

                                <optgroup label="Administrative Staff">
                                    @foreach($staffMembers as $staff)
                                        <option value="{{ $staff->id }}"
                                                data-type="staff"
                                            {{ old('employee_type') === 'staff'
                                                && old('employee_id') == $staff->id
                                                ? 'selected' : '' }}>
                                            {{ $staff->name }}
                                        </option>
                                    @endforeach
                                </optgroup>

                            </select>

                            <small class="text-muted">
                                Choose the employee receiving the leave.
                            </small>
                        </div>

                        <hr class="my-4">

                        {{-- Leave Type --}}
                        <div class="mb-3">
                            <label for="leave_type" class="form-label fw-semibold">
                                Leave Type <span class="text-danger">*</span>
                            </label>

                            <select name="leave_type"
                                    id="leave_type"
                                    class="form-select"
                                    required>

                                <option value="">Select leave type</option>

                                <option value="annual"
                                    {{ old('leave_type') === 'annual' ? 'selected' : '' }}>
                                    Annual Leave
                                </option>

                                <option value="sick"
                                    {{ old('leave_type') === 'sick' ? 'selected' : '' }}>
                                    Sick Leave
                                </option>

                                <option value="casual"
                                    {{ old('leave_type') === 'casual' ? 'selected' : '' }}>
                                    Casual Leave
                                </option>

                                <option value="emergency"
                                    {{ old('leave_type') === 'emergency' ? 'selected' : '' }}>
                                    Emergency Leave
                                </option>
                            </select>
                        </div>

                        {{-- Leave Dates --}}
                        <div class="row g-3 mb-3">

                            <div class="col-md-6">
                                <label for="start_date" class="form-label fw-semibold">
                                    Start Date <span class="text-danger">*</span>
                                </label>

                                <input type="date"
                                       name="start_date"
                                       id="start_date"
                                       class="form-control"
                                       value="{{ old('start_date') }}"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label for="end_date" class="form-label fw-semibold">
                                    End Date <span class="text-danger">*</span>
                                </label>

                                <input type="date"
                                       name="end_date"
                                       id="end_date"
                                       class="form-control"
                                       value="{{ old('end_date') }}"
                                       required>
                            </div>

                        </div>

                        {{-- Leave Reason --}}
                        <div class="mb-4">
                            <label for="reason" class="form-label fw-semibold">
                                Reason for Leave <span class="text-danger">*</span>
                            </label>

                            <textarea name="reason"
                                      id="reason"
                                      rows="5"
                                      class="form-control"
                                      placeholder="Explain the reason for this leave application..."
                                      required>{{ old('reason') }}</textarea>
                        </div>

                        {{-- Information --}}
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            Every new leave application will have
                            <strong>Pending</strong> status until reviewed by
                            an authorized administrator.
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('leaves.index') }}"
                               class="btn btn-light border">
                                Cancel
                            </a>

                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-send me-1"></i>
                                Submit Application
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

        {{-- Information Panel --}}
        <div class="col-lg-3 col-xl-4 mt-4 mt-lg-0">

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="fw-bold">
                        <i class="bi bi-clipboard-check text-primary me-2"></i>
                        Application Guidelines
                    </h6>

                    <ul class="small text-muted ps-3 mb-0">
                        <li class="mb-2">Select the correct employee.</li>
                        <li class="mb-2">Choose the appropriate leave type.</li>
                        <li class="mb-2">Enter accurate start and end dates.</li>
                        <li>Provide a clear reason for the application.</li>
                    </ul>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Leave Types</h6>

                    <div class="mb-2">
                        <span class="badge bg-primary">Annual</span>
                        <small class="text-muted">Planned leave</small>
                    </div>

                    <div class="mb-2">
                        <span class="badge bg-warning text-dark">Sick</span>
                        <small class="text-muted">Medical reasons</small>
                    </div>

                    <div class="mb-2">
                        <span class="badge bg-info text-dark">Casual</span>
                        <small class="text-muted">Personal matters</small>
                    </div>

                    <div>
                        <span class="badge bg-danger">Emergency</span>
                        <small class="text-muted">Urgent situations</small>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

{{-- Employee Category Filtering --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const employeeType = document.getElementById('employee_type');
    const employeeSelect = document.getElementById('employee_id');

    function filterEmployees() {
        const selectedType = employeeType.value;

        employeeSelect.value = '';

        Array.from(employeeSelect.options).forEach(function (option) {
            if (!option.dataset.type) {
                option.hidden = false;
                return;
            }

            option.hidden = selectedType !== ''
                && option.dataset.type !== selectedType;
        });
    }

    employeeType.addEventListener('change', filterEmployees);

    filterEmployees();
});
</script>
@endsection
