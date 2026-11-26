@extends('layouts.app')

@section('title', 'Edit Instructor Salary')
@section('topbar', 'Edit Instructor Salary')

@section('content')
<div class="breadcrumbs">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <i class="bi bi-chevron-right"></i>
    <a href="{{ route('payroll.index') }}">Payroll</a>
    <i class="bi bi-chevron-right"></i>
    <a href="{{ route('payroll.salaries') }}">Salary Management</a>
    <i class="bi bi-chevron-right"></i>
    <span>Edit Salary</span>
</div>

<div class="page-heading">
    <div>
        <div class="eyebrow">COMPENSATION</div>
        <h1>Edit Instructor Salary</h1>
        <p class="page-subtitle">
            Update the salary arrangement for {{ $salary->instructor->name }}.
        </p>
    </div>

    <div class="heading-actions">
        <a href="{{ route('payroll.salaries') }}" class="btn btn-light-outline">
            <i class="bi bi-arrow-left me-2"></i>Back to Salaries
        </a>
    </div>
</div>

<section class="panel p-4">
    <div class="mb-4">
        <strong>Instructor Information</strong>
        <p class="text-secondary small mb-0">
            Instructor: {{ $salary->instructor->name }}
        </p>
        <p class="text-secondary small mb-0">
            Department: {{ $salary->instructor->department }}
        </p>
        <p class="text-secondary small mb-0">
            Effective from: {{ $salary->effective_from->format('M j, Y') }}
        </p>
    </div>

    <form method="POST"
          action="{{ route('payroll.salary.update', $salary->id) }}">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label for="basic_salary" class="form-label">
                    Basic Salary
                </label>
                <input
                    type="number"
                    step="0.01"
                    min="0.01"
                    name="basic_salary"
                    id="basic_salary"
                    class="form-control @error('basic_salary') is-invalid @enderror"
                    value="{{ old('basic_salary', $salary->basic_salary) }}"
                    required
                >
                @error('basic_salary')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="currency" class="form-label">
                    Currency
                </label>
                <select
                    name="currency"
                    id="currency"
                    class="form-select @error('currency') is-invalid @enderror"
                    required
                >
                    @foreach ($currencies as $currency)
                        <option value="{{ $currency }}"
                            @selected(old('currency', $salary->currency) === $currency)>
                            {{ $currency }}
                        </option>
                    @endforeach
                </select>
                @error('currency')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="allowances" class="form-label">
                    Allowances
                </label>
                <input
                    type="number"
                    step="0.01"
                    min="0"
                    name="allowances"
                    id="allowances"
                    class="form-control @error('allowances') is-invalid @enderror"
                    value="{{ old('allowances', $salary->allowances) }}"
                >
                @error('allowances')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="deductions" class="form-label">
                    Deductions
                </label>
                <input
                    type="number"
                    step="0.01"
                    min="0"
                    name="deductions"
                    id="deductions"
                    class="form-control @error('deductions') is-invalid @enderror"
                    value="{{ old('deductions', $salary->deductions) }}"
                >
                @error('deductions')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="notes" class="form-label">
                    Notes
                </label>
                <textarea
                    name="notes"
                    id="notes"
                    rows="4"
                    maxlength="5000"
                    class="form-control @error('notes') is-invalid @enderror"
                >{{ old('notes', $salary->notes) }}</textarea>
                @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="alert alert-info mt-4">
            <i class="bi bi-shield-check me-2"></i>
            Historical payroll records and payment transactions are protected.
            Salary records already used in payroll cannot be edited.
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle me-2"></i>Save Changes
            </button>

            <a href="{{ route('payroll.salaries') }}"
               class="btn btn-light-outline">
                Cancel
            </a>
        </div>
    </form>
</section>
@endsection
