@extends('layouts.app')

@section('title', 'Add Instructor Salary')
@section('topbar', 'Salary Management')

@section('content')
<div class="breadcrumbs">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <i class="bi bi-chevron-right"></i>
    <a href="{{ route('payroll.index') }}">Payroll</a>
    <i class="bi bi-chevron-right"></i>
    <a href="{{ route('payroll.salaries') }}">Salaries</a>
    <i class="bi bi-chevron-right"></i>
    <span>Add salary</span>
</div>

<div class="page-heading">
    <div>
        <div class="eyebrow">COMPENSATION SETUP</div>
        <h1>Add Instructor Salary</h1>
        <p class="page-subtitle">
            Enter the salary terms that should apply from the selected effective date.
        </p>
    </div>
</div>

<section class="panel p-4">
    <form method="POST" action="{{ route('payroll.salary.store') }}">
        @csrf

        <div class="row g-4">
            <div class="col-12">
                <label for="instructor_id" class="form-label">Instructor *</label>
                <select id="instructor_id"
                        name="instructor_id"
                        class="form-select"
                        required>
                    <option value="">Select instructor</option>
                    @foreach ($instructors as $instructor)
                        <option value="{{ $instructor->id }}"
                            @selected((string) old('instructor_id') === (string) $instructor->id)>
                            {{ $instructor->name }} — {{ $instructor->department }}
                        </option>
                    @endforeach
                </select>
                @error('instructor_id')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="basic_salary" class="form-label">Basic monthly salary *</label>
                <input id="basic_salary"
                       type="number"
                       name="basic_salary"
                       class="form-control"
                       min="0.01"
                       max="9999999999999.99"
                       step="0.01"
                       value="{{ old('basic_salary') }}"
                       required>
                @error('basic_salary')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="currency" class="form-label">Currency *</label>
                <select id="currency" name="currency" class="form-select" required>
                    <option value="">Select currency</option>
                    @foreach ($currencies as $currency)
                        <option value="{{ $currency }}"
                            @selected(old('currency', 'INR') === $currency)>
                            {{ $currency }}
                        </option>
                    @endforeach
                </select>
                @error('currency')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="allowances" class="form-label">Monthly allowances</label>
                <input id="allowances"
                       type="number"
                       name="allowances"
                       class="form-control"
                       min="0"
                       max="9999999999999.99"
                       step="0.01"
                       value="{{ old('allowances', '0.00') }}">
                @error('allowances')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="deductions" class="form-label">Monthly deductions</label>
                <input id="deductions"
                       type="number"
                       name="deductions"
                       class="form-control"
                       min="0"
                       max="9999999999999.99"
                       step="0.01"
                       value="{{ old('deductions', '0.00') }}">
                @error('deductions')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="effective_from" class="form-label">Effective from *</label>
                <input id="effective_from"
                       type="date"
                       name="effective_from"
                       class="form-control"
                       value="{{ old('effective_from', now()->toDateString()) }}"
                       required>
                @error('effective_from')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="effective_to" class="form-label">Effective until</label>
                <input id="effective_to"
                       type="date"
                       name="effective_to"
                       class="form-control"
                       value="{{ old('effective_to') }}">
                <div class="form-text">
                    Leave blank for an open-ended salary period.
                </div>
                @error('effective_to')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="notes" class="form-label">Notes</label>
                <textarea id="notes"
                          name="notes"
                          class="form-control"
                          rows="3"
                          maxlength="5000"
                          placeholder="Optional salary notes">{{ old('notes') }}</textarea>
                @error('notes')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('payroll.salaries') }}" class="btn btn-light-outline">
                Cancel
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check2-circle me-2"></i>Save salary
            </button>
        </div>
    </form>
</section>
@endsection
