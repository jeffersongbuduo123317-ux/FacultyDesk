@extends('layouts.app')

@section('title', 'Generate Payroll')
@section('topbar', 'Generate Monthly Payroll')

@section('content')
<div class="breadcrumbs">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <i class="bi bi-chevron-right"></i>
    <a href="{{ route('payroll.index') }}">Payroll</a>
    <i class="bi bi-chevron-right"></i>
    <span>Generate Payroll</span>
</div>

<div class="page-heading">
    <div>
        <div class="eyebrow">MONTHLY PAYROLL</div>
        <h1>Generate Payroll</h1>
        <p class="page-subtitle">
            Create payroll records using instructor salaries effective for the selected month.
        </p>
    </div>
    <div class="heading-actions">
        <a href="{{ route('payroll.index') }}" class="btn btn-light-outline">
            <i class="bi bi-arrow-left me-2"></i>Back to Payroll
        </a>
    </div>
</div>

<section class="panel p-4">
    <div class="d-flex align-items-start gap-3 mb-4">
        <div class="support-icon">
            <i class="bi bi-calendar2-check"></i>
        </div>
        <div>
            <h2 class="h5 mb-1">Select payroll period</h2>
            <p class="text-secondary mb-0">
                Choose the month and year for which you want to generate payroll.
            </p>
        </div>
    </div>

    <form method="POST" action="{{ route('payroll.generate') }}">
        @csrf

        <div class="row g-3">
            <div class="col-md-6">
                <label for="month" class="form-label">Payroll month *</label>
                <select id="month"
                        name="month"
                        class="form-select"
                        required>
                    @foreach (range(1, 12) as $number)
                        <option value="{{ $number }}"
                            @selected((int) old('month', $month) === $number)>
                            {{ \Carbon\Carbon::create()->month($number)->format('F') }}
                        </option>
                    @endforeach
                </select>
                @error('month')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="year" class="form-label">Payroll year *</label>
                <select id="year"
                        name="year"
                        class="form-select"
                        required>
                    @for ($number = now()->year - 5; $number <= now()->year + 1; $number++)
                        <option value="{{ $number }}"
                            @selected((int) old('year', $year) === $number)>
                            {{ $number }}
                        </option>
                    @endfor
                </select>
                @error('year')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Payroll generation should use each instructor's salary effective during
                    the selected period. Review the generated records before recording payments.
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('payroll.index') }}" class="btn btn-light-outline">
                Cancel
            </a>
            <button type="submit"
                    class="btn btn-primary"
                    onclick="return confirm('Generate payroll for the selected month and year? Existing payroll records should not be duplicated.');">
                <i class="bi bi-calendar-plus me-2"></i>Generate Payroll
            </button>
        </div>
    </form>
</section>
@endsection
