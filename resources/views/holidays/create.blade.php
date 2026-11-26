@extends('layouts.app')

@section('title', 'Add Holiday')
@section('topbar', 'Add Holiday')

@section('content')

<div class="page-heading">
    <div>
        <div class="eyebrow">FACULTY OPERATIONS</div>
        <h1>Add New Holiday</h1>
        <p>Register an official holiday in the institutional calendar.</p>
    </div>

    <div class="heading-actions">
        <a href="{{ route('holidays.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Holidays
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="panel">

            <div class="panel-heading">
                <div>
                    <h2>Holiday Information</h2>
                    <p>Enter the details of the holiday below.</p>
                </div>
                <span class="stat-icon icon-blue">
                    <i class="bi bi-calendar-plus"></i>
                </span>
            </div>

            <form action="{{ route('holidays.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="holiday_name" class="form-label">
                        Holiday Name <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="holiday_name"
                        id="holiday_name"
                        class="form-control @error('holiday_name') is-invalid @enderror"
                        value="{{ old('holiday_name') }}"
                        placeholder="e.g. Independence Day"
                        maxlength="255"
                        required>

                    @error('holiday_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="holiday_date" class="form-label">
                        Holiday Date <span class="text-danger">*</span>
                    </label>

                    <input
                        type="date"
                        name="holiday_date"
                        id="holiday_date"
                        class="form-control @error('holiday_date') is-invalid @enderror"
                        value="{{ old('holiday_date') }}"
                        required>

                    @error('holiday_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label">
                        Description
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        rows="4"
                        class="form-control @error('description') is-invalid @enderror"
                        placeholder="Enter additional information about this holiday...">{{ old('description') }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('holidays.index') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>
                        Save Holiday
                    </button>
                </div>

            </form>

        </div>

    </div>
</div>

@endsection
