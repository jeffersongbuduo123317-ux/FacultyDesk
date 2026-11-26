@extends('layouts.app')

@section('content')

<style>
    @media print {
        @page { size: A4 landscape; margin: 12mm; }
        body { background: #fff !important; color: #111 !important; font-size: 10px !important; }
        .no-print, nav, aside, .sidebar, .pagination, .btn, .alert,
        header, footer, .navbar { display: none !important; }
        .container-fluid { width: 100% !important; max-width: 100% !important; padding: 0 !important; margin: 0 !important; }
        .card { box-shadow: none !important; border: 1px solid #ddd !important; margin-bottom: 12px !important; }
        .card-body.table-responsive { overflow: visible !important; }
        .row { display: block !important; }
        .row > [class*="col-"] { display: inline-block !important; vertical-align: top; width: 48% !important; }
        table { width: 100% !important; font-size: 9px !important; border-collapse: collapse !important; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; break-inside: avoid; }
        .text-success { color: #198754 !important; }
        .text-danger { color: #dc3545 !important; }
        .card-header, .badge { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
    }
</style>


<div class="container-fluid py-4">

    {{-- Page Header --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">Financial Reports</h2>

            <p class="text-muted mb-0">

                Payroll expenditure, payment history and outstanding balances

            </p>

        </div>

        <div class="d-flex gap-2 no-print">
            <a href="{{ route('payroll.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Payroll Dashboard
            </a>
            <button type="button" class="btn btn-outline-dark" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Print Report
            </button>
        </div>

    </div>

    {{-- Success and Error Messages --}}

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

        </div>

    @endif

    @if($errors->any())

        <div class="alert alert-danger">

            <strong>Please check the following:</strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- Report Filters --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">

            <h5 class="mb-0">Filter Financial Reports</h5>

        </div>

        <div class="card-body">

            <form method="GET" action="{{ route('payroll.reports') }}">

                <div class="row g-3">

                    <div class="col-md-3">

                        <label class="form-label">Year</label>

                        <input

                            type="number"

                            name="year"

                            class="form-control"

                            min="2000"

                            max="2100"

                            value="{{ $filters['year'] ?? '' }}"

                            placeholder="e.g. 2026"

                        >

                    </div>

                    <div class="col-md-3">

                        <label class="form-label">Month</label>

                        <select name="month" class="form-select">

                            <option value="">All Months</option>

                            @foreach(range(1, 12) as $month)

                                <option

                                    value="{{ $month }}"

                                    @selected(($filters['month'] ?? '') == $month)

                                >

                                    {{ \Carbon\Carbon::create()->month($month)->format('F') }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-3">

                        <label class="form-label">Instructor</label>

                        <select name="instructor_id" class="form-select">

                            <option value="">All Instructors</option>

                            @foreach($instructors as $instructor)

                                <option

                                    value="{{ $instructor->id }}"

                                    @selected(($filters['instructor_id'] ?? '') == $instructor->id)

                                >

                                    {{ $instructor->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-3">

                        <label class="form-label">Currency</label>

                        <select name="currency" class="form-select">

                            <option value="">All Currencies</option>

                            @foreach($currencies as $currency)

                                <option

                                    value="{{ $currency }}"

                                    @selected(($filters['currency'] ?? '') == $currency)

                                >

                                    {{ $currency }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-12">

                        <button type="submit" class="btn btn-primary">

                            <i class="bi bi-funnel me-1"></i> Apply Filters

                        </button>

                        <a href="{{ route('payroll.reports') }}"

                           class="btn btn-outline-secondary">

                            Reset Filters

                        </a>

                        <a href="{{ route('payroll.reports.excel', $filters) }}"

                           class="btn btn-success">

                            <i class="bi bi-file-earmark-excel me-1"></i>

                            Export Excel

                        </a>

                        <a href="{{ route('payroll.reports.pdf', $filters) }}"

                           class="btn btn-danger">

                            <i class="bi bi-file-earmark-pdf me-1"></i>

                            Export PDF

                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- Currency-wise Financial Summary --}}

    <div class="mb-4">

        <h5 class="fw-bold mb-3">Financial Summary by Currency</h5>

        <div class="row g-3">

            @forelse($summary as $item)

                <div class="col-xl-4 col-md-6">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-body">

                            <div class="d-flex justify-content-between mb-3">

                                <h5 class="fw-bold mb-0">

                                    {{ $item->currency }}

                                </h5>

                                <span class="badge bg-primary">

                                    {{ $item->payroll_count }} Payroll Records

                                </span>

                            </div>

                            <div class="mb-3">

                                <small class="text-muted">Total Payroll Due</small>

                                <h4 class="fw-bold mb-0">

                                    {{ $item->currency }}

                                    {{ number_format((float) $item->total_due, 2) }}

                                </h4>

                            </div>

                            <div class="mb-3">

                                <small class="text-muted">Total Paid</small>

                                <h5 class="text-success fw-semibold mb-0">

                                    {{ $item->currency }}

                                    {{ number_format((float) $item->total_paid, 2) }}

                                </h5>

                            </div>

                            <div>

                                <small class="text-muted">Outstanding Balance</small>

                                <h5 class="text-danger fw-semibold mb-0">

                                    {{ $item->currency }}

                                    {{ number_format((float) $item->balance_due, 2) }}

                                </h5>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="alert alert-info">

                        No financial summary records found for these filters.

                    </div>

                </div>

            @endforelse

        </div>

    </div>

    {{-- Monthly Expenditure --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">

            <h5 class="mb-0">Monthly Payroll Expenditure</h5>

        </div>

        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th>Payroll Period</th>

                        <th>Currency</th>

                        <th>Payroll Records</th>

                        <th>Total Due</th>

                        <th>Total Paid</th>

                        <th>Balance</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($monthlyExpenditure as $item)

                        <tr>

                            <td>

                                {{ \Carbon\Carbon::create(

                                    $item->payroll_year,

                                    $item->payroll_month,

                                    1

                                )->format('F Y') }}

                            </td>

                            <td>

                                <span class="badge bg-secondary">

                                    {{ $item->currency }}

                                </span>

                            </td>

                            <td>{{ $item->payroll_count }}</td>

                            <td>

                                {{ $item->currency }}

                                {{ number_format((float) $item->total_due, 2) }}

                            </td>

                            <td class="text-success">

                                {{ $item->currency }}

                                {{ number_format((float) $item->total_paid, 2) }}

                            </td>

                            <td class="text-danger">

                                {{ $item->currency }}

                                {{ number_format((float) $item->balance_due, 2) }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="text-center text-muted py-4">

                                No monthly expenditure records found.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- Payment History --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">

            <h5 class="mb-0">Instructor Payment History</h5>

        </div>

        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th>Receipt Number</th>

                        <th>Instructor</th>

                        <th>Payment Date</th>

                        <th>Method</th>

                        <th>Amount</th>

                        <th>Recorded By</th>

                        <th class="no-print">Receipt</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($payments as $payment)

                        <tr>

                            <td>{{ $payment->receipt_number }}</td>

                            <td>

                                {{ $payment->payrollRecord?->instructor?->name ?? 'N/A' }}

                            </td>

                            <td>

                                {{ $payment->payment_date?->format('d M Y') ?? 'N/A' }}

                            </td>

                            <td>

                                {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}

                            </td>

                            <td class="fw-semibold text-success">

                                {{ $payment->currency }}

                                {{ number_format((float) $payment->amount, 2) }}

                            </td>

                            <td>

                                {{ $payment->recordedBy?->name ?? 'N/A' }}

                            </td>

                            <td>

                                <a href="{{ route('payroll.receipt', $payment) }}"

                                   class="btn btn-sm btn-outline-primary">

                                    View

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="text-center text-muted py-4">

                                No payment transactions found.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

            {{ $payments->links() }}

        </div>

    </div>

    {{-- Outstanding Balances --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">

            <h5 class="mb-0">Outstanding Instructor Balances</h5>

        </div>

        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th>Instructor</th>

                        <th>Payroll Period</th>

                        <th>Currency</th>

                        <th>Total Due</th>

                        <th>Total Paid</th>

                        <th>Outstanding</th>

                        <th>Status</th>

                        <th class="no-print">Details</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($outstandingBalances as $record)

                        <tr>

                            <td>

                                {{ $record->instructor?->name ?? 'N/A' }}

                            </td>

                            <td>

                                {{ \Carbon\Carbon::create(

                                    $record->payroll_year,

                                    $record->payroll_month,

                                    1

                                )->format('F Y') }}

                            </td>

                            <td>{{ $record->currency }}</td>

                            <td>

                                {{ $record->currency }}

                                {{ number_format((float) $record->total_due, 2) }}

                            </td>

                            <td class="text-success">

                                {{ $record->currency }}

                                {{ number_format((float) $record->total_paid, 2) }}

                            </td>

                            <td class="fw-bold text-danger">

                                {{ $record->currency }}

                                {{ number_format((float) $record->balance_due, 2) }}

                            </td>

                            <td>

                                <span class="badge bg-warning text-dark">

                                    {{ ucfirst(str_replace('_', ' ', $record->status)) }}

                                </span>

                            </td>

                            <td>

                                <a href="{{ route('payroll.show', $record) }}"

                                   class="btn btn-sm btn-outline-primary">

                                    View

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8" class="text-center text-muted py-4">

                                No outstanding balances found.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

            {{ $outstandingBalances->links() }}

        </div>

    </div>

    <div class="text-muted small text-center mt-4">

        FacultyDesk Financial Reports |

        Generated {{ now()->format('d M Y, h:i A') }}

    </div>

</div>

@endsection
