@php
    $payrollRecord = $paymentTransaction->payrollRecord;
    $instructor = $payrollRecord?->instructor;
    $currency = $paymentTransaction->currency ?? 'INR';

    $paymentDate = $paymentTransaction->payment_date
        ? \Carbon\Carbon::parse($paymentTransaction->payment_date)
        : null;

    $money = function ($amount) use ($currency) {
        return $currency . ' ' . number_format((float) ($amount ?? 0), 2);
    };
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FacultyDesk Payment Receipt</title>

    <style>
        @page {
            margin: 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #263445;
            line-height: 1.6;
        }

        .header {
            background: #243b68;
            color: white;
            padding: 22px;
            text-align: center;
        }

        .header h1 {
            font-size: 25px;
            margin: 0;
        }

        .header p {
            margin: 5px 0 0;
        }

        .receipt-title {
            text-align: center;
            margin: 25px 0;
        }

        .receipt-title h2 {
            margin-bottom: 5px;
            color: #243b68;
        }

        .section-title {
            background: #eef2f8;
            padding: 9px;
            font-weight: bold;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        td, th {
            padding: 10px;
            border: 1px solid #d9e0ea;
            text-align: left;
        }

        th {
            background: #f4f6fa;
            width: 38%;
        }

        .amount {
            color: #087443;
            font-size: 17px;
            font-weight: bold;
        }

        .footer {
            margin-top: 35px;
            padding-top: 12px;
            border-top: 1px solid #d9e0ea;
            text-align: center;
            color: #68758a;
            font-size: 10px;
        }

        .status {
            color: #087443;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>FacultyDesk</h1>
        <p>Instructor Management System</p>
    </div>

    <div class="receipt-title">
        <h2>PAYMENT RECEIPT</h2>
        <p>Instructor Salary Payment Confirmation</p>
    </div>

    <div class="section-title">Receipt Information</div>

    <table>
        <tr>
            <th>Receipt Number</th>
            <td>{{ $paymentTransaction->receipt_number }}</td>
        </tr>
        <tr>
            <th>Payment Date</th>
            <td>
                {{ $paymentDate ? $paymentDate->format('d M Y') : 'Not available' }}
            </td>
        </tr>
        <tr>
            <th>Payment Status</th>
            <td class="status">Payment Recorded</td>
        </tr>
    </table>

    <div class="section-title">Instructor Information</div>

    <table>
        <tr>
            <th>Instructor Name</th>
            <td>{{ $instructor?->name ?? 'Not available' }}</td>
        </tr>
        <tr>
            <th>Department</th>
            <td>{{ $instructor?->department ?? 'Not available' }}</td>
        </tr>
        <tr>
            <th>Payroll Period</th>
            <td>
                @if ($payrollRecord)
                    {{ \Carbon\Carbon::create(
                        (int) $payrollRecord->payroll_year,
                        (int) $payrollRecord->payroll_month,
                        1
                    )->format('F Y') }}
                @else
                    Not available
                @endif
            </td>
        </tr>
    </table>

    <div class="section-title">Payment Details</div>

    <table>
        <tr>
            <th>Payment Amount</th>
            <td class="amount">
                {{ $money($paymentTransaction->amount) }}
            </td>
        </tr>
        <tr>
            <th>Payment Method</th>
            <td>
                {{ ucwords(str_replace('_', ' ', $paymentTransaction->payment_method)) }}
            </td>
        </tr>
        <tr>
            <th>Transaction Reference</th>
            <td>
                {{ $paymentTransaction->transaction_reference ?: 'Not provided' }}
            </td>
        </tr>
        <tr>
            <th>Recorded By</th>
            <td>
                {{ $paymentTransaction->recordedBy?->name ?? 'Not available' }}
            </td>
        </tr>
    </table>

    <div class="section-title">Payroll Balance Summary</div>

    <table>
        <tr>
            <th>Total Salary Due</th>
            <td>{{ $money($payrollRecord?->total_due) }}</td>
        </tr>
        <tr>
            <th>Total Paid</th>
            <td>{{ $money($payrollRecord?->total_paid) }}</td>
        </tr>
        <tr>
            <th>Outstanding Balance</th>
            <td>{{ $money($payrollRecord?->balance_due) }}</td>
        </tr>
    </table>

    @if ($paymentTransaction->notes)
        <div class="section-title">Payment Notes</div>
        <p>{{ $paymentTransaction->notes }}</p>
    @endif

    <div class="footer">
        <p><strong>Thank you.</strong></p>
        <p>This is a computer-generated payment receipt from FacultyDesk.</p>
        <p>FacultyDesk - Instructor Management System</p>
    </div>

</body>
</html>
