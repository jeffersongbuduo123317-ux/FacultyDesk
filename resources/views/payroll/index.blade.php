@extends('layouts.app')

@section('title', 'Payroll')
@section('topbar', 'Payroll Management')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="text-uppercase small text-secondary mb-2">Finance workspace</div>
            <h1 class="h3 fw-bold mb-1">Payroll Management</h1>
            <p class="text-secondary mb-0">
                Manage instructor salaries, monthly payroll and payments.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('payroll.salaries') }}" class="btn btn-outline-primary">
                <i class="bi bi-cash-stack me-1"></i> Manage Salaries
            </a>

            <a href="{{ route('payroll.generate.form') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Generate Payroll
            </a>
        </div>
    </div>

    @php
        $payrollCount = $payrollCount ?? 0;
        $pendingCount = $pendingCount ?? 0;
        $records = $records ?? collect();

        $inrSummary = $inrSummary ?? [
            'total_due' => 0,
            'total_paid' => 0,
            'balance_due' => 0,
        ];

        $usdSummary = $usdSummary ?? [
            'total_due' => 0,
            'total_paid' => 0,
            'balance_due' => 0,
        ];
    @endphp

    <div class="row g-3 mb-4">

        {{-- Payroll Records --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="text-secondary small mb-2">Payroll records</div>
                    <div class="fs-3 fw-bold">{{ $payrollCount }}</div>
                    <div class="small text-secondary mt-1">All generated periods</div>
                </div>
            </div>
        </div>

        {{-- Awaiting Payment --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="text-secondary small mb-2">Awaiting payment</div>
                    <div class="fs-3 fw-bold text-warning">{{ $pendingCount }}</div>
                    <div class="small text-secondary mt-1">
                        Pending or partially paid
                    </div>
                </div>
            </div>
        </div>

        {{-- INR Summary --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="text-secondary small">Indian Rupee</div>
                        <span class="badge bg-light text-dark">INR</span>
                    </div>

                    <div class="fs-4 fw-bold">
                        ₹{{ number_format((float) $inrSummary['total_due'], 2) }}
                    </div>
                    <div class="small text-secondary mb-3">Total payroll due</div>

                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-secondary">Total paid</span>
                        <span class="text-success fw-semibold">
                            ₹{{ number_format((float) $inrSummary['total_paid'], 2) }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between small">
                        <span class="text-secondary">Outstanding</span>
                        <span class="fw-semibold">
                            ₹{{ number_format((float) $inrSummary['balance_due'], 2) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- USD Summary --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="text-secondary small">US Dollar</div>
                        <span class="badge bg-light text-dark">USD</span>
                    </div>

                    <div class="fs-4 fw-bold">
                        ${{ number_format((float) $usdSummary['total_due'], 2) }}
                    </div>
                    <div class="small text-secondary mb-3">Total payroll due</div>

                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-secondary">Total paid</span>
                        <span class="text-success fw-semibold">
                            ${{ number_format((float) $usdSummary['total_paid'], 2) }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between small">
                        <span class="text-secondary">Outstanding</span>
                        <span class="fw-semibold">
                            ${{ number_format((float) $usdSummary['balance_due'], 2) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Recent Payroll Records --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">

            <div class="p-4 border-bottom">
                <h2 class="h5 fw-bold mb-1">Recent payroll records</h2>
                <p class="small text-secondary mb-0">
                    Review payroll periods and open individual records.
                </p>
            </div>

            @if ($records->isEmpty())

                <div class="text-center py-5 px-3">
                    <i class="bi bi-receipt fs-1 text-secondary"></i>
                    <h3 class="h5 mt-3">No payroll records yet</h3>
                    <p class="text-secondary">
                        Add instructor salary details before generating monthly payroll.
                    </p>
                    <a href="{{ route('payroll.salaries') }}" class="btn btn-primary">
                        Manage instructor salaries
                    </a>
                </div>

            @else

                <div class="table-responsive">
                    <table class="table align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="px-4">Instructor</th>
                                <th>Period</th>
                                <th>Amount due</th>
                                <th>Paid</th>
                                <th>Balance</th>
                                <th>Status</th>
                                <th class="text-end px-4">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($records as $record)
                                <tr>
                                    <td class="px-4">
                                        <div class="fw-semibold">
                                            {{ $record->instructor?->name ?? 'Instructor unavailable' }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ sprintf('%02d', $record->payroll_month) }}/{{ $record->payroll_year }}
                                    </td>

                                    <td>
                                        {{ $record->currency }}
                                        {{ number_format((float) $record->total_due, 2) }}
                                    </td>

                                    <td class="text-success">
                                        {{ $record->currency }}
                                        {{ number_format((float) $record->total_paid, 2) }}
                                    </td>

                                    <td>
                                        {{ $record->currency }}
                                        {{ number_format((float) $record->balance_due, 2) }}
                                    </td>

                                    <td>
                                        <span class="badge bg-light text-dark">
                                            {{ ucfirst(str_replace('_', ' ', $record->status)) }}
                                        </span>
                                    </td>

                                    <td class="text-end px-4">
                                        <a href="{{ route('payroll.show', $record) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

                <div class="p-3">
                    {{ $records->links() }}
                </div>

            @endif

        </div>
    </div>

</div>
@endsection
