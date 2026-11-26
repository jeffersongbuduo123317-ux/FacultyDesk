@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Payroll Details</h1>
            <p class="text-muted mb-0">
                View instructor salary, payroll status, and payment history.
            </p>
        </div>

        <a href="{{ route('payroll.index') }}" class="btn btn-outline-secondary">
            Back to Payroll
        </a>
    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"
                    aria-label="Close"></button>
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

    @php
        $instructor = $payrollRecord->instructor ?? null;
        $currency = $payrollRecord->currency ?: 'INR';

        $money = function ($amount) use ($currency) {
            return $currency . ' ' . number_format((float) ($amount ?? 0), 2);
        };

        $monthName = \Carbon\Carbon::create(
            (int) $payrollRecord->payroll_year,
            (int) $payrollRecord->payroll_month,
            1
        )->format('F');

        $status = strtolower($payrollRecord->status ?? 'pending');

        $statusClass = match ($status) {
            'paid' => 'bg-success',
            'partial', 'partially_paid', 'partially paid' => 'bg-info text-dark',
            'pending' => 'bg-warning text-dark',
            default => 'bg-secondary',
        };
// Always use a collection for payment history.
$payments = $payrollRecord->payments ?? collect();
    @endphp

    {{-- Instructor and Payroll Information --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h2 class="h5 mb-0">Instructor and Payroll Information</h2>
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
                        {{ $monthName }} {{ $payrollRecord->payroll_year }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small mb-1">Payroll Record ID</div>
                    <div>#{{ $payrollRecord->id }}</div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small mb-1">Currency</div>
                    <div>{{ $currency }}</div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small mb-1">Payment Status</div>
                    <div>
                        <span class="badge {{ $statusClass }}">
                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small mb-1">Created On</div>
                    <div>
                        {{ $payrollRecord->created_at?->format('d M Y, h:i A') ?? '—' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Salary Breakdown --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h2 class="h5 mb-0">Salary Breakdown</h2>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <tbody>
                        <tr>
                            <th scope="row" class="w-50">Basic Salary</th>
                            <td>{{ $money($payrollRecord->basic_salary) }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Allowances</th>
                            <td>{{ $money($payrollRecord->allowances) }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Deductions</th>
                            <td>{{ $money($payrollRecord->deductions) }}</td>
                        </tr>
                        <tr class="table-light">
                            <th scope="row">Total Salary Due</th>
                            <th>{{ $money($payrollRecord->total_due) }}</th>
                        </tr>
                        <tr>
                            <th scope="row">Total Paid</th>
                            <td class="text-success fw-semibold">
                                {{ $money($payrollRecord->total_paid) }}
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Outstanding Balance</th>
                            <td class="fw-bold {{ (float) $payrollRecord->balance_due > 0 ? 'text-danger' : 'text-success' }}">
                                {{ $money($payrollRecord->balance_due) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
        @if ((float) $payrollRecord->balance_due > 0)
            <a
                href="{{ route('payroll.payment.create', ['payrollRecord' => $payrollRecord->id]) }}"
                class="btn btn-primary"
            >
                Record Payment
            </a>
        @endif

        <a href="{{ route('payroll.index') }}" class="btn btn-outline-secondary">
            Return to Payroll Dashboard
        </a>
    </div>

    {{-- Payment History --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h2 class="h5 mb-0">Payment History</h2>
        </div>

        <div class="card-body">
            @if ($payments->isEmpty())
                <div class="text-center py-4">
                    <h3 class="h6">No Payments Recorded</h3>
                    <p class="text-muted mb-0">
                        Payment transactions will appear here after a payment is recorded.
                    </p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Receipt Number</th>
                                <th scope="col">Payment Date</th>
                                <th scope="col">Amount</th>
                                <th scope="col">Payment Method</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($payments as $payment)
                                <tr>
                                    <td>{{ $payment->receipt_number ?? '—' }}</td>

                                    <td>
                                        {{ $payment->payment_date
                                            ? \Carbon\Carbon::parse($payment->payment_date)->format('d M Y')
                                            : ($payment->created_at?->format('d M Y') ?? '—') }}
                                    </td>

                                    <td class="fw-semibold">
                                        {{ $money($payment->amount) }}
                                    </td>

                                    <td>{{ $payment->payment_method ?? '—' }}</td>

                                    <td>
                                        @if (\Illuminate\Support\Facades\Route::has('payroll.receipt'))
                                            <a
                                                href="{{ route('payroll.receipt', ['paymentTransaction' => $payment->id]) }}"
                                                class="btn btn-sm btn-outline-primary"
                                            >
                                                View Receipt
                                            </a>
                                        @else
                                            <span class="text-muted">Unavailable</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
