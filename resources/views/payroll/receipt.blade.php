@extends('layouts.app')

@section('content')

@php
    $payrollRecord = $paymentTransaction->payrollRecord;
    $instructor = $payrollRecord?->instructor;

    $currency = $paymentTransaction->currency
        ?? $payrollRecord?->currency
        ?? 'INR';

    $currencySymbol = $currency === 'INR' ? '₹' : $currency;

    $paymentDate = $paymentTransaction->payment_date
        ? \Carbon\Carbon::parse($paymentTransaction->payment_date)
        : null;

    $payrollPeriod = $payrollRecord
        ? \Carbon\Carbon::createFromDate(
            (int) $payrollRecord->payroll_year,
            (int) $payrollRecord->payroll_month,
            1
        )->format('F Y')
        : 'Not available';

    $totalDue = (float) ($payrollRecord?->total_due ?? 0);
    $totalPaid = (float) ($payrollRecord?->total_paid ?? 0);
    $balance = (float) ($payrollRecord?->balance_due ?? 0);

    $amountPaid = (float) $paymentTransaction->amount;

    $paymentMethod = ucfirst(
        str_replace('_', ' ', $paymentTransaction->payment_method ?? 'N/A')
    );
@endphp

<div class="container-fluid py-4 receipt-page">

    {{-- Page Actions --}}
    <div class="d-flex justify-content-between align-items-center mb-4 receipt-actions">

        <div>
            <h2 class="fw-bold mb-1">PAYMENT RECEIPT</h2>
            <p class="text-muted mb-0">
                Instructor salary payment confirmation
            </p>
        </div>

        <div class="d-flex gap-2">

            <button onclick="window.print()" class="btn btn-primary">
                <i class="bi bi-printer me-1"></i> Print Receipt
            </button>

            <a href="{{ route('payroll.receipt.download', $paymentTransaction) }}"
               class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i> Download PDF
            </a>

            <a href="{{ route('payroll.index') }}"
               class="btn btn-outline-secondary">
                Back to Payroll
            </a>

        </div>
    </div>

    {{-- Receipt Paper --}}
    <div class="receipt-paper mx-auto">

        {{-- Receipt Header --}}
        <div class="receipt-header">

            <div>
                <h2 class="brand-name mb-1">FacultyDesk</h2>
                <p class="text-muted mb-0">
                    Instructor Administration System
                </p>
            </div>

            <div class="text-end">
                <h3 class="fw-bold mb-1">PAYMENT RECEIPT</h3>

                <strong>
                    {{ $paymentTransaction->receipt_number ?? 'N/A' }}
                </strong>
            </div>

        </div>

        <hr>

        {{-- Payment Status --}}
        <div class="mb-4">
            <span class="badge bg-success">
                Payment Recorded
            </span>
        </div>

        {{-- Instructor Information --}}
        <section class="mb-4">

            <h5 class="fw-bold mb-3">Instructor Information</h5>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Instructor Name</small>
                    <strong>{{ $instructor?->name ?? 'N/A' }}</strong>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Email Address</small>
                    <strong>{{ $instructor?->email ?? 'N/A' }}</strong>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Department</small>
                    <strong>{{ $instructor?->department ?? 'N/A' }}</strong>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Designation</small>
                    <strong>{{ $instructor?->designation ?? 'N/A' }}</strong>
                </div>

            </div>
        </section>

        <hr>

        {{-- Payment Information --}}
        <section class="mb-4">

            <h5 class="fw-bold mb-3">Payment Information</h5>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Receipt Number</small>
                    <strong>
                        {{ $paymentTransaction->receipt_number ?? 'N/A' }}
                    </strong>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Payroll Period</small>
                    <strong>{{ $payrollPeriod }}</strong>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Payment Date</small>
                    <strong>
                        {{ $paymentDate?->format('d F Y') ?? 'N/A' }}
                    </strong>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Payment Method</small>
                    <strong>{{ $paymentMethod }}</strong>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Transaction Reference</small>
                    <strong>
                        {{ $paymentTransaction->transaction_reference ?? 'N/A' }}
                    </strong>
                </div>

            </div>

        </section>

        <hr>

        {{-- Financial Summary --}}
        <section class="mb-4">

            <h5 class="fw-bold mb-3">Payment Summary</h5>

            <div class="table-responsive">

                <table class="table table-bordered">

                    <tbody>

                        <tr>
                            <th>Total Salary Due</th>
                            <td class="text-end">
                                {{ $currencySymbol }}
                                {{ number_format($totalDue, 2) }}
                            </td>
                        </tr>

                        <tr>
                            <th>Amount Paid in This Transaction</th>
                            <td class="text-end fw-bold text-success">
                                {{ $currencySymbol }}
                                {{ number_format($amountPaid, 2) }}
                            </td>
                        </tr>

                        <tr>
                            <th>Total Paid to Date</th>
                            <td class="text-end">
                                {{ $currencySymbol }}
                                {{ number_format($totalPaid, 2) }}
                            </td>
                        </tr>

                        <tr>
                            <th>Outstanding Balance</th>
                            <td class="text-end fw-bold text-danger">
                                {{ $currencySymbol }}
                                {{ number_format($balance, 2) }}
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

        {{-- Additional Notes --}}
        @if($paymentTransaction->notes)

            <section class="mb-4">
                <h5 class="fw-bold">Payment Notes</h5>

                <p class="text-muted">
                    {{ $paymentTransaction->notes }}
                </p>
            </section>

        @endif

        <hr>

        {{-- Receipt Footer --}}
        <div class="receipt-footer text-center mt-4">

            <h6 class="fw-bold">Thank You</h6>

            <p class="text-muted mb-1">
                This is a computer-generated payment receipt from FacultyDesk.
            </p>

            <small class="text-muted">
                Please retain this receipt for your financial records.
            </small>

        </div>

    </div>

</div>

@endsection
