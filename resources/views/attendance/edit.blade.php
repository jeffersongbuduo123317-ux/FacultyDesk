@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Edit Attendance</h2>
            <p class="text-muted mb-0">Update an instructor or staff attendance record.</p>
        </div>

        <a href="{{ route('attendance.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Attendance
        </a>
    </div>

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

    @php
        $currentEmployeeType = old(
            'employee_type',
            $attendance->instructor_id ? 'instructor' : 'staff'
        );

        $currentEmployeeId = old(
            'employee_id',
            $attendance->instructor_id ?? $attendance->staff_member_id
        );
    @endphp

    <form action="{{ route('attendance.update', $attendance) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-4">

            <div class="col-lg-8">

                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">Employee Information</h5>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Employee Type *</label>

                                <select name="employee_type" id="employee_type"
                                    class="form-select @error('employee_type') is-invalid @enderror"
                                    required>

                                    <option value="instructor"
                                        {{ $currentEmployeeType === 'instructor' ? 'selected' : '' }}>
                                        Instructor
                                    </option>

                                    <option value="staff"
                                        {{ $currentEmployeeType === 'staff' ? 'selected' : '' }}>
                                        Staff Member
                                    </option>

                                </select>

                                @error('employee_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Select Employee *</label>

                                <select name="employee_id" id="employee_id"
                                    class="form-select @error('employee_id') is-invalid @enderror"
                                    required>
                                    <option value="">Select an employee</option>
                                </select>

                                @error('employee_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Attendance Date *</label>

                                <input type="date" name="attendance_date"
                                    class="form-control @error('attendance_date') is-invalid @enderror"
                                    value="{{ old('attendance_date', $attendance->attendance_date?->format('Y-m-d')) }}"
                                    required>

                                @error('attendance_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Attendance Status *</label>

                                <select name="status"
                                    class="form-select @error('status') is-invalid @enderror"
                                    required>

                                    @foreach([
                                        'present' => 'Present',
                                        'absent' => 'Absent',
                                        'late' => 'Late',
                                        'half_day' => 'Half Day'
                                    ] as $value => $label)

                                        <option value="{{ $value }}"
                                            {{ old('status', $attendance->status) === $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">Working Hours and Remarks</h5>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Check-in Time</label>

                                <input type="time" name="check_in"
                                    class="form-control @error('check_in') is-invalid @enderror"
                                    value="{{ old('check_in', $attendance->check_in ? substr((string) $attendance->check_in, 0, 5) : '') }}">

                                @error('check_in')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Check-out Time</label>

                                <input type="time" name="check_out"
                                    class="form-control @error('check_out') is-invalid @enderror"
                                    value="{{ old('check_out', $attendance->check_out ? substr((string) $attendance->check_out, 0, 5) : '') }}">

                                @error('check_out')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Remarks</label>

                                <textarea name="remarks" rows="4"
                                    class="form-control"
                                    placeholder="Enter additional attendance notes...">{{ old('remarks', $attendance->remarks) }}</textarea>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            <div class="col-lg-4">

                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">Record Information</h5>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <small class="text-muted d-block">Record ID</small>
                            <strong>#{{ $attendance->id }}</strong>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block">Recorded By</small>
                            <strong>{{ $attendance->recordedBy?->name ?? 'System' }}</strong>
                        </div>

                        <div>
                            <small class="text-muted d-block">Last Updated</small>
                            <strong>{{ $attendance->updated_at?->format('d M Y, h:i A') }}</strong>
                        </div>

                    </div>
                </div>

            </div>

        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">

            <a href="{{ route('attendance.index') }}" class="btn btn-light border">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-1"></i> Update Attendance
            </button>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const employeeType = document.getElementById('employee_type');
    const employeeSelect = document.getElementById('employee_id');

    const employees = {
        instructor: @json($instructors->map(fn($employee) => [
            'id' => $employee->id,
            'name' => $employee->name
        ])->values()),

        staff: @json($staffMembers->map(fn($employee) => [
            'id' => $employee->id,
            'name' => $employee->name
        ])->values())
    };

    function loadEmployees(selectedId = '') {

        const type = employeeType.value;

        employeeSelect.innerHTML = '<option value="">Select an employee</option>';

        if (!employees[type]) {
            return;
        }

        employees[type].forEach(function (employee) {

            const option = document.createElement('option');

            option.value = employee.id;
            option.textContent = employee.name;

            if (String(employee.id) === String(selectedId)) {
                option.selected = true;
            }

            employeeSelect.appendChild(option);
        });
    }

    employeeType.addEventListener('change', function () {
        loadEmployees();
    });

    loadEmployees(@json($currentEmployeeId));

});
</script>
@endsection
