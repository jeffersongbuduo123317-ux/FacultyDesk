<?php

namespace App\Exports;

use App\Models\PayrollRecord;
use App\Models\PaymentTransaction;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class FinancialReportExport implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection(): Collection
    {
        $payrollQuery = PayrollRecord::with('instructor');
        $paymentQuery = PaymentTransaction::with('payrollRecord.instructor');

        if (!empty($this->filters['year'])) {
            $payrollQuery->where('payroll_year', $this->filters['year']);
            $paymentQuery->whereHas('payrollRecord', function ($query) {
                $query->where('payroll_year', $this->filters['year']);
            });
        }

        if (!empty($this->filters['month'])) {
            $payrollQuery->where('payroll_month', $this->filters['month']);
            $paymentQuery->whereHas('payrollRecord', function ($query) {
                $query->where('payroll_month', $this->filters['month']);
            });
        }

        if (!empty($this->filters['instructor_id'])) {
            $payrollQuery->where('instructor_id', $this->filters['instructor_id']);
            $paymentQuery->whereHas('payrollRecord', function ($query) {
                $query->where('instructor_id', $this->filters['instructor_id']);
            });
        }

        if (!empty($this->filters['currency'])) {
            $payrollQuery->where('currency', $this->filters['currency']);
            $paymentQuery->whereHas('payrollRecord', function ($query) {
                $query->where('currency', $this->filters['currency']);
            });
        }

        $rows = collect();

        foreach ($payrollQuery->orderBy('payroll_year')->orderBy('payroll_month')->get() as $record) {
            $rows->push([
                'section' => 'PAYROLL',
                'instructor' => $record->instructor->name ?? 'N/A',
                'year' => $record->payroll_year,
                'month' => $record->payroll_month,
                'currency' => $record->currency,
                'amount_due' => $record->total_due,
                'amount_paid' => $record->total_paid,
                'balance' => $record->balance_due,
                'payment_date' => '',
                'receipt_number' => '',
                'payment_method' => '',
                'reference' => '',
            ]);
        }

        foreach ($paymentQuery->orderBy('payment_date')->get() as $payment) {
            $record = $payment->payrollRecord;

            $rows->push([
                'section' => 'PAYMENT',
                'instructor' => $record->instructor->name ?? 'N/A',
                'year' => $record->payroll_year,
                'month' => $record->payroll_month,
                'currency' => $payment->currency,
                'amount_due' => '',
                'amount_paid' => $payment->amount,
                'balance' => '',
                'payment_date' => $payment->payment_date,
                'receipt_number' => $payment->receipt_number,
                'payment_method' => $payment->payment_method,
                'reference' => $payment->transaction_reference,
            ]);
        }

        return $rows;
    }

    public function headings(): array
    {
        return [
            'Section',
            'Instructor',
            'Year',
            'Month',
            'Currency',
            'Amount Due',
            'Amount Paid',
            'Balance',
            'Payment Date',
            'Receipt Number',
            'Payment Method',
            'Transaction Reference',
        ];
    }

    public function title(): string
    {
        return 'Financial Report';
    }
}
