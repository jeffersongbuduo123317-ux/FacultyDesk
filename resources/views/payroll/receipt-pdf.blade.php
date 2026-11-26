<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>FacultyDesk Payment Receipt</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
            margin: 30px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #1f4e79;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #1f4e79;
            margin: 0;
            font-size: 25px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .receipt-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 20px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 9px;
            text-align: left;
        }
        th {
            background-color: #f0f3f7;
            width: 35%;
        }
        .amount {
            font-size: 16px;
            font-weight: bold;
            color: #1f4e79;
        }
        .notes {
            padding: 12px;
            background: #f7f7f7;
            border: 1px solid #ddd;
            margin-top: 15px;
        }
        .footer {
            text-align: center;
            margin-top: 35px;
            color: #777;
            font-size: 10px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>FacultyDesk</h1>
        <p>Instructor Management System</p>
        <p>Official Payment Receipt</p>
    </div>

    <div class="receipt-title">PAYMENT RECEIPT</div>

    <table>
        <tr>
            <th>Receipt Number</th>
            <td>{{ $paymentTransaction->receipt_number }}</td>
        </tr>
        <tr>
            <th>Payment Date</th>
            <td>{{ $paymentTransaction->payment_date }}</td>
        </tr>
        <tr>
            <th>Payment Amount</th>
            <td class="amount">
                {{ $paymentTransaction->currency }}
                {{ number_format((float) $paymentTransaction->amount, 2) }}
            </td>
        </tr>
        <tr>
            <th>Payment Method</th>
            <td>{{ ucwords(str_replace('_', ' ', $paymentTransaction->payment_method)) }}</td>
        </tr>
        <tr>
            <th>Transaction Reference</th>
            <td>{{ $paymentTransaction->transaction_reference ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Recorded By</th>
            <td>{{ $paymentTransaction->recordedBy->name ?? 'N/A' }}</td>
        </tr>
    </table>

    <h3>Instructor Information</h3>

    <table>
        <tr>
            <th>Instructor Name</th>
            <td>{{ $paymentTransaction->payrollRecord->instructor->name ?? 'N/A' }}</td>
        </tr>
    </table>

        <h3>Payroll Information</h3>

    <table>
        <tr>
            <th>Payroll Period</th>
            <td>
                {{ date('F', mktime(0, 0, 0, (int) $paymentTransaction->payrollRecord->payroll_month, 1)) }}
                {{ $paymentTransaction->payrollRecord->payroll_year }}
            </td>
        </tr>
        <tr>
            <th>Basic Salary</th>
            <td>
                {{ $paymentTransaction->currency }}
                {{ number_format((float) $paymentTransaction->payrollRecord->basic_salary, 2) }}
            </td>
        </tr>
        <tr>
            <th>Allowances</th>
            <td>
                {{ $paymentTransaction->currency }}
                {{ number_format((float) $paymentTransaction->payrollRecord->allowances, 2) }}
            </td>
        </tr>
        <tr>
            <th>Deductions</th>
            <td>
                {{ $paymentTransaction->currency }}
                {{ number_format((float) $paymentTransaction->payrollRecord->deductions, 2) }}
            </td>
        </tr>
        <tr>
            <th>Total Payroll Amount</th>
            <td>
                {{ $paymentTransaction->currency }}
                {{ number_format((float) $paymentTransaction->payrollRecord->total_due, 2) }}
            </td>
        </tr>
        <tr>
            <th>Total Paid</th>
            <td>
                {{ $paymentTransaction->currency }}
                {{ number_format((float) $paymentTransaction->payrollRecord->total_paid, 2) }}
            </td>
        </tr>
        <tr>
            <th>Balance Due</th>
            <td>
                {{ $paymentTransaction->currency }}
                {{ number_format((float) $paymentTransaction->payrollRecord->balance_due, 2) }}
            </td>
        </tr>
        <tr>
            <th>Payment Status</th>
            <td>
                {{ ucfirst(str_replace('_', ' ', $paymentTransaction->payrollRecord->status)) }}
            </td>
        </tr>
    </table>
