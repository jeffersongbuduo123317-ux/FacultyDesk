@extends('layouts.app')

@section('title', 'Record Instructor Payment')
@section('topbar', 'Payroll / Record Payment')

@section('content')

@php
    $instructor = $payrollRecord->instructor;
    $currency = $payrollRecord->currency ?: 'INR';
    $balance = (float) $payrollRecord->balance_due;

    $money = function ($amount) use ($currency) {
        return $currency . ' ' . number_format((float) ($amount ?? 0), 2);
    };
@endphp

<div class="container-fluid py-3">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Record Instructor Payment</h1>
            <p class="text-muted mb-0">
                Record a payment against an existing payroll record.
            </p>
        </div>

        <a href="{{ route('payroll.show', $payrollRecord) }}"
           class="btn btn-outline-secondary">
            Back to Payroll Details
        </a>
    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Payroll Summary --}}
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-white py-3">
            <h2 class="h5 mb-0">Payroll Summary</h2>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-6">
                    <div class="text-muted small mb-1">Instructor</div>
                    <div class="fw-semibold">
                        {{ $instructor?->name ?? 'Instructor not available' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small mb-1">Payroll Period</div>
                    <div class="fw-semibold">
                        {{ \Carbon\Carbon::create(
                            (int) $payrollRecord->payroll_year,
                            (int) $payrollRecord->payroll_month,
                            1
                        )->format('F Y') }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small mb-1">Total Salary Due</div>
                    <div class="fw-semibold">
                        {{ $money($payrollRecord->total_due) }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small mb-1">Already Paid</div>
                    <div class="fw-semibold text-success">
                        {{ $money($payrollRecord->total_paid) }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small mb-1">Outstanding Balance</div>
                    <div class="fw-bold text-danger">
                        {{ $money($balance) }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Payment Information --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h2 class="h5 mb-0">Payment Information</h2>
        </div>

        <div class="card-body">

            @if ($balance <= 0)

                <div class="alert alert-success mb-0">
                    This payroll record has no outstanding balance.
                    No additional payment is required.
                </div>

            @else

                <form
                    action="{{ route('payroll.payment.store', $payrollRecord) }}"
                    method="POST"
                >
                    @csrf

                    <div class="row g-3">

                        {{-- Payment Amount --}}
                        <div class="col-md-6">
                            <label for="amount" class="form-label">
                                Payment Amount ({{ $currency }})
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="number"
                                id="amount"
                                name="amount"
                                class="form-control @error('amount') is-invalid @enderror"
                                min="0.01"
                                max="{{ number_format($balance, 2, '.', '') }}"
                                step="0.01"
                                value="{{ old('amount') }}"
                                placeholder="Enter payment amount"
                                required
                            >

                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="form-text">
                                Maximum payment allowed: {{ $money($balance) }}
                            </div>
                        </div>

                        {{-- Payment Date --}}
                        <div class="col-md-6">
                            <label for="payment_date" class="form-label">
                                Payment Date
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="date"
                                id="payment_date"
                                name="payment_date"
                                class="form-control @error('payment_date') is-invalid @enderror"
                                value="{{ old('payment_date', now()->toDateString()) }}"
                                max="{{ now()->toDateString() }}"
                                required
                            >

                            @error('payment_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Payment Method --}}
                        <div class="col-md-6">
                            <label for="payment_method" class="form-label">
                                Payment Method
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                id="payment_method"
                                name="payment_method"
                                class="form-select @error('payment_method') is-invalid @enderror"
                                required
                            >
                                <option value="">Select payment method</option>

                                <option value="cash"
                                    @selected(old('payment_method') === 'cash')>
                                    Cash
                                </option>

                                <option value="bank_transfer"
                                    @selected(old('payment_method') === 'bank_transfer')>
                                    Bank Transfer
                                </option>

                                <option value="upi"
                                    @selected(old('payment_method') === 'upi')>
                                    UPI
                                </option>

                                <option value="mobile_money"
                                    @selected(old('payment_method') === 'mobile_money')>
                                    Mobile Money
                                </option>

                                <option value="cheque"
                                    @selected(old('payment_method') === 'cheque')>
                                    Cheque
                                </option>

                                <option value="other"
                                    @selected(old('payment_method') === 'other')>
                                    Other
                                </option>
                            </select>

                            @error('payment_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Transaction Reference --}}
                        <div class="col-md-6">
                            <label for="transaction_reference" class="form-label">
                                Transaction Reference
                            </label>

                            <input
                                type="text"
                                id="transaction_reference"
                                name="transaction_reference"
                                class="form-control @error('transaction_reference') is-invalid @enderror"
                                value="{{ old('transaction_reference') }}"
                                maxlength="255"
                                placeholder="Optional transaction or cheque number"
                            >

                            @error('transaction_reference')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Payment Notes --}}
                        <div class="col-12">
                            <label for="notes" class="form-label">
                                Payment Notes
                            </label>

                            <textarea
                                id="notes"
                                name="notes"
                                rows="3"
                                maxlength="5000"
                                class="form-control @error('notes') is-invalid @enderror"
                                placeholder="Optional payment remarks"
                            >{{ old('notes') }}</textarea>

                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    {{-- Form Actions --}}
                    <div class="d-flex flex-wrap gap-2 mt-4">

                        <button type="submit" class="btn btn-primary">
                            Save Payment
                        </button>

                        <a
                            href="{{ route('payroll.show', $payrollRecord) }}"
                            class="btn btn-outline-secondary"
                        >
                            Cancel
                        </a>

                    </div>

                </form>

            @endif

        </div>
    </div>

</div>

@endsection
