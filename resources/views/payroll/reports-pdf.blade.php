<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>FacultyDesk Financial Report</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #263238;
            line-height: 1.5;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #173f70;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #173f70;
            font-size: 25px;
            margin: 0;
        }

        .header p {
            margin: 4px 0;
        }

        h3 {
            color: #173f70;
            margin-top: 22px;
            margin-bottom: 8px;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        th, td {
            border: 1px solid #d5dce5;
            padding: 7px;
            text-align: left;
        }

        th {
            background-color: #173f70;
            color: #ffffff;
            font-weight: bold;
        }

        .summary th {
            background-color: #eaf0f7;
            color: #173f70;
        }

        .right {
            text-align: right;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 10px;
            border-top: 1px solid #ccc;
            font-size: 9px;
            color: #666;
        }

        .empty {
            text-align: center;
            color: #777;
            padding: 12px;
        }

        .filter-info {
            margin-bottom: 15px;
            padding: 8px;
            background: #f2f5f9;
        }

        .page-break {
            page-break-before: always;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>FacultyDesk</h1>
        <p>Instructor Management System</p>
        <p><strong>FINANCIAL REPORT</strong></p>
    </div>

    <div class="filter-info">
        <strong>Report Filters:</strong>
        Year: {{ $filters['year'] ?? 'All' }} |
        Month: {{ !empty($filters['month'])
            ? \Carbon\Carbon::create()->month($filters['month'])->format('F')
            : 'All' }} |
        Currency: {{ $filters['currency'] ?? 'All' }} |
        Generated: {{ now()->format('d M Y, h:i A') }}
    </div>

    <h3>1. Financial Summary by Currency</h3>

    <table class="summary">
        <thead>
            <tr>
                <th>Currency</th>
                <th>Payroll Records</th>
                <th>Total Due</th>
                <th>Total Paid</th>
                <th>Balance Due</th>
            </tr>
        </thead>
        <tbody>
            @forelse($summary as $item)
                <tr>
                    <td>{{ $item->currency }}</td>
                    <td>{{ $item->payroll_count }}</td>
                    <td>{{ number_format((float) $item->total_due, 2) }}</td>
                    <td>{{ number_format((float) $item->total_paid, 2) }}</td>
                    <td>{{ number_format((float) $item->balance_due, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty">
                        No financial summary records found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h3>2. Monthly Payroll Expenditure</h3>

    <table>
        <thead>
            <tr>
                <th>Payroll Period</th>
                <th>Currency</th>
                <th>Records</th>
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
                    <td>{{ $item->currency }}</td>
                    <td>{{ $item->payroll_count }}</td>
                    <td>{{ number_format((float) $item->total_due, 2) }}</td>
                    <td>{{ number_format((float) $item->total_paid, 2) }}</td>
                    <td>{{ number_format((float) $item->balance_due, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">
                        No monthly expenditure records found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h3>3. Instructor Payment History</h3>

    <table>
        <thead>
            <tr>
                <th>Receipt Number</th>
                <th>Instructor</th>
                <th>Payment Date</th>
                <th>Method</th>
                <th>Currency</th>
                <th>Amount</th>
                <th>Recorded By</th>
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
                        {{ $payment->payment_date
                            ? \Carbon\Carbon::parse($payment->payment_date)->format('d M Y')
                            : 'N/A' }}
                    </td>
                    <td>
                        {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}
                    </td>
                    <td>{{ $payment->currency }}</td>
                    <td>{{ number_format((float) $payment->amount, 2) }}</td>
                    <td>{{ $payment->recordedBy?->name ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty">
                        No payment transactions found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h3>4. Outstanding Instructor Balances</h3>

    <table>
        <thead>
            <tr>
                <th>Instructor</th>
                <th>Payroll Period</th>
                <th>Currency</th>
                <th>Total Due</th>
                <th>Total Paid</th>
                <th>Outstanding</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($outstandingBalances as $record)
                <tr>
                    <td>{{ $record->instructor?->name ?? 'N/A' }}</td>
                    <td>
                        {{ \Carbon\Carbon::create(
                            $record->payroll_year,
                            $record->payroll_month,
                            1
                        )->format('F Y') }}
                    </td>
                    <td>{{ $record->currency }}</td>
                    <td>{{ number_format((float) $record->total_due, 2) }}</td>
                    <td>{{ number_format((float) $record->total_paid, 2) }}</td>
                    <td>{{ number_format((float) $record->balance_due, 2) }}</td>
                    <td>
                        {{ ucfirst(str_replace('_', ' ', $record->status)) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty">
                        No outstanding balances found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        FacultyDesk Instructor Management System |
        Confidential Financial Report |
        Generated {{ now()->format('d M Y, h:i A') }}
    </div>

</body>
</html>
