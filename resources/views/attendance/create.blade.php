@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Record Attendance</h2>
            <p class="text-muted mb-0">Record daily attendance for instructors and staff.</p>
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

    <form action="{{ route('attendance.store') }}" method="POST">
        @csrf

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
                                    <option value="">Select Employee Type</option>
                                    <option value="instructor" {{ old('employee_type') == 'instructor' ? 'selected' : '' }}>
                                        Instructor
                                    </option>
                                    <option value="staff" {{ old('employee_type') == 'staff' ? 'selected' : '' }}>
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
                                    value="{{ old('attendance_date', now()->format('Y-m-d')) }}"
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
                                    <option value="">Select Status</option>
                                    <option value="present" {{ old('status') == 'present' ? 'selected' : '' }}>Present</option>
                                    <option value="absent" {{ old('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                                    <option value="late" {{ old('status') == 'late' ? 'selected' : '' }}>Late</option>
                                    <option value="half_day" {{ old('status') == 'half_day' ? 'selected' : '' }}>Half Day</option>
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
                        <h5 class="fw-bold mb-0">Working Hours</h5>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Check-in Time</label>
                                <input type="time" name="check_in"
                                    class="form-control @error('check_in') is-invalid @enderror"
                                    value="{{ old('check_in') }}">
                                @error('check_in')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Check-out Time</label>
                                <input type="time" name="check_out"
                                    class="form-control @error('check_out') is-invalid @enderror"
                                    value="{{ old('check_out') }}">
                                @error('check_out')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Remarks</label>
                                <textarea name="remarks" rows="4"
                                    class="form-control"
                                    placeholder="Enter additional attendance notes...">{{ old('remarks') }}</textarea>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">Attendance Guidelines</h5>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <span class="badge bg-success-subtle text-success">Present</span>
                            <p class="small text-muted mt-1">Employee attended work normally.</p>
                        </div>

                        <div class="mb-3">
                            <span class="badge bg-danger-subtle text-danger">Absent</span>
                            <p class="small text-muted mt-1">Employee did not attend work.</p>
                        </div>

                        <div class="mb-3">
                            <span class="badge bg-warning-subtle text-warning">Late</span>
                            <p class="small text-muted mt-1">Employee arrived later than the scheduled time.</p>
                        </div>

                        <div>
                            <span class="badge bg-info-subtle text-info">Half Day</span>
                            <p class="small text-muted mt-1">Employee completed a half working day.</p>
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
                <i class="bi bi-check-circle me-1"></i> Save Attendance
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

        if (!type || !employees[type]) {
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

    loadEmployees(@json(old('employee_id')));
});
</script>
@endsection
