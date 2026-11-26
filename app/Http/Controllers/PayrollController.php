<?php

namespace App\Http\Controllers;
use App\Exports\FinancialReportExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Instructor;
use App\Models\InstructorSalary;
use App\Models\PayrollRecord;
use App\Models\PaymentTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class PayrollController extends Controller
{
    private const CURRENCIES = [
        'USD', 'INR', 'LRD', 'EUR', 'GBP', 'GHS', 'NGN',
    ];

    /**
     * Display payroll records and dashboard summaries.
     */
   
public function index(Request $request)
{
    $query = PayrollRecord::with('instructor')
        ->orderByDesc('payroll_year')
        ->orderByDesc('payroll_month')
        ->orderByDesc('id');

    if ($request->filled('year')) {
        $query->where('payroll_year', $request->integer('year'));
    }

    if ($request->filled('month')) {
        $query->where('payroll_month', $request->integer('month'));
    }

    if ($request->filled('status')) {
        $request->validate([
            'status' => [
                'required',
                Rule::in(['pending', 'partially_paid', 'paid']),
            ],
        ]);

        $query->where('status', $request->input('status'));
    }

    $records = $query->paginate(15)->withQueryString();

    $payrollCount = PayrollRecord::count();

    $pendingCount = PayrollRecord::whereIn(
        'status',
        ['pending', 'partially_paid']
    )->count();

    $paidCount = PayrollRecord::where('status', 'paid')->count();

    // INR financial summary
    $inrSummary = [
        'total_due' => PayrollRecord::where('currency', 'INR')->sum('total_due'),
        'total_paid' => PayrollRecord::where('currency', 'INR')->sum('total_paid'),
        'balance_due' => PayrollRecord::where('currency', 'INR')->sum('balance_due'),
    ];

    // USD financial summary
    $usdSummary = [
        'total_due' => PayrollRecord::where('currency', 'USD')->sum('total_due'),
        'total_paid' => PayrollRecord::where('currency', 'USD')->sum('total_paid'),
        'balance_due' => PayrollRecord::where('currency', 'USD')->sum('balance_due'),
    ];

    return view('payroll.index', compact(
        'records',
        'payrollCount',
        'pendingCount',
        'paidCount',
        'inrSummary',
        'usdSummary'
    ));
}
    /**
     * Display financial reports with currency-aware summaries,
     * monthly payroll expenditure, payment history and outstanding balances.
     */
    public function financialReports(Request $request)
    {
        $filters = $request->validate([
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'month' => ['nullable', 'integer', 'between:1,12'],
            'instructor_id' => ['nullable', 'integer', 'exists:instructors,id'],
            'currency' => ['nullable', Rule::in(self::CURRENCIES)],
        ]);

        // Apply filters consistently to payroll-based report queries.
        $applyFilters = function ($query) use ($filters) {
            if (!empty($filters['year'])) {
                $query->where('payroll_year', $filters['year']);
            }

            if (!empty($filters['month'])) {
                $query->where('payroll_month', $filters['month']);
            }

            if (!empty($filters['instructor_id'])) {
                $query->where('instructor_id', $filters['instructor_id']);
            }

            if (!empty($filters['currency'])) {
                $query->where('currency', $filters['currency']);
            }

            return $query;
        };

        // Keep totals separated by currency; never add unlike currencies.
        $summary = $applyFilters(PayrollRecord::query())
            ->select('currency')
            ->selectRaw('SUM(total_due) AS total_due')
            ->selectRaw('SUM(total_paid) AS total_paid')
            ->selectRaw('SUM(balance_due) AS balance_due')
            ->selectRaw('COUNT(*) AS payroll_count')
            ->groupBy('currency')
            ->orderBy('currency')
            ->get();

        // Monthly expenditure, grouped by month and currency.
        $monthlyExpenditure = $applyFilters(PayrollRecord::query())
            ->select('payroll_year', 'payroll_month', 'currency')
            ->selectRaw('SUM(total_due) AS total_due')
            ->selectRaw('SUM(total_paid) AS total_paid')
            ->selectRaw('SUM(balance_due) AS balance_due')
            ->selectRaw('COUNT(*) AS payroll_count')
            ->groupBy('payroll_year', 'payroll_month', 'currency')
            ->orderByDesc('payroll_year')
            ->orderByDesc('payroll_month')
            ->orderBy('currency')
            ->get();

        // Payment transactions belonging to the filtered payroll records.
        $payments = PaymentTransaction::with([
            'payrollRecord.instructor',
            'recordedBy',
        ])
            ->whereHas('payrollRecord', function ($query) use ($applyFilters) {
                $applyFilters($query);
            })
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'payments_page')
            ->withQueryString();

        // Payroll records with an outstanding balance.
        $outstandingBalances = $applyFilters(
            PayrollRecord::with('instructor')
        )
            ->where('balance_due', '>', 0)
            ->orderByDesc('payroll_year')
            ->orderByDesc('payroll_month')
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'outstanding_page')
            ->withQueryString();

        $instructors = Instructor::orderBy('name')->get();

        return view('payroll.reports', [
            'summary' => $summary,
            'monthlyExpenditure' => $monthlyExpenditure,
            'payments' => $payments,
            'outstandingBalances' => $outstandingBalances,
            'instructors' => $instructors,
            'currencies' => self::CURRENCIES,
            'filters' => $filters,
        ]);
    }

    /**
     * Export filtered financial reports to PDF.
     */
    public function exportFinancialReportsPdf(Request $request)
    {
        $filters = $request->validate([
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'month' => ['nullable', 'integer', 'between:1,12'],
            'instructor_id' => [
                'nullable',
                'integer',
                'exists:instructors,id',
            ],
            'currency' => [
                'nullable',
                Rule::in(self::CURRENCIES),
            ],
        ]);

        $applyFilters = function ($query) use ($filters) {
            if (!empty($filters['year'])) {
                $query->where('payroll_year', $filters['year']);
            }

            if (!empty($filters['month'])) {
                $query->where('payroll_month', $filters['month']);
            }

            if (!empty($filters['instructor_id'])) {
                $query->where('instructor_id', $filters['instructor_id']);
            }

            if (!empty($filters['currency'])) {
                $query->where('currency', $filters['currency']);
            }

            return $query;
        };

        $summary = $applyFilters(PayrollRecord::query())
            ->select('currency')
            ->selectRaw('SUM(total_due) AS total_due')
            ->selectRaw('SUM(total_paid) AS total_paid')
            ->selectRaw('SUM(balance_due) AS balance_due')
            ->selectRaw('COUNT(*) AS payroll_count')
            ->groupBy('currency')
            ->orderBy('currency')
            ->get();

        $monthlyExpenditure = $applyFilters(PayrollRecord::query())
            ->select('payroll_year', 'payroll_month', 'currency')
            ->selectRaw('SUM(total_due) AS total_due')
            ->selectRaw('SUM(total_paid) AS total_paid')
            ->selectRaw('SUM(balance_due) AS balance_due')
            ->selectRaw('COUNT(*) AS payroll_count')
            ->groupBy('payroll_year', 'payroll_month', 'currency')
            ->orderByDesc('payroll_year')
            ->orderByDesc('payroll_month')
            ->orderBy('currency')
            ->get();

        $payments = PaymentTransaction::with([
            'payrollRecord.instructor',
            'recordedBy',
        ])
            ->whereHas('payrollRecord', function ($query) use ($applyFilters) {
                $applyFilters($query);
            })
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->get();

        $outstandingBalances = $applyFilters(
            PayrollRecord::with('instructor')
        )
            ->where('balance_due', '>', 0)
            ->orderByDesc('payroll_year')
            ->orderByDesc('payroll_month')
            ->orderByDesc('id')
            ->get();

        $pdf = Pdf::loadView('payroll.reports-pdf', [
            'summary' => $summary,
            'monthlyExpenditure' => $monthlyExpenditure,
            'payments' => $payments,
            'outstandingBalances' => $outstandingBalances,
            'filters' => $filters,
        ])->setPaper('a4', 'landscape');

        return $pdf->download(
            'FacultyDesk-Financial-Report-'
            . now()->format('Y-m-d_H-i-s')
            . '.pdf'
        );
    }
    /**
     * Display the edit form for an instructor salary.
     * Salary records already used by payroll are locked to protect history.
     */
   public function editSalary(InstructorSalary $instructorSalary)
{
    abort_unless(
        auth()->user()?->role === 'admin',
        403,
        'Only administrators can edit instructor salaries.'
    );

    $instructorSalary->load('instructor');

        if ($instructorSalary->payrollRecords()->exists()) {
            return redirect()
                ->route('payroll.salaries')
                ->with('error', 'This salary has already been used for payroll and cannot be edited. Create a new salary period instead.');
        }

        return view('payroll.salary-edit', [
            'salary' => $instructorSalary,
            'currencies' => self::CURRENCIES,
        ]);
    }

    /**
     * Update a salary record only when it has not been used by payroll.
     * Existing payroll snapshots and payment transactions are never changed.
     */
    public function updateSalary(Request $request, InstructorSalary $instructorSalary)
{
    abort_unless(
        auth()->user()?->role === 'admin',
        403,
        'Only administrators can update instructor salaries.'
    );

    $validated = $request->validate([
            'basic_salary' => [
                'required',
                'numeric',
                'min:0.01',
                'max:9999999999999.99',
            ],
            'currency' => [
                'required',
                Rule::in(self::CURRENCIES),
            ],
            'allowances' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999999.99',
            ],
            'deductions' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999999.99',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $totalDue = round(
            (float) $validated['basic_salary']
            + (float) ($validated['allowances'] ?? 0)
            - (float) ($validated['deductions'] ?? 0),
            2
        );

        if ($totalDue < 0) {
            throw ValidationException::withMessages([
                'deductions' => 'Deductions cannot exceed the combined basic salary and allowances.',
            ]);
        }

        DB::transaction(function () use ($instructorSalary, $validated) {
            $salary = InstructorSalary::whereKey($instructorSalary->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($salary->payrollRecords()->exists()) {
                throw ValidationException::withMessages([
                    'basic_salary' => 'This salary has already been used for payroll and cannot be edited. Create a new salary period instead.',
                ]);
            }

            $salary->update([
                'basic_salary' => $validated['basic_salary'],
                'currency' => $validated['currency'],
                'allowances' => $validated['allowances'] ?? 0,
                'deductions' => $validated['deductions'] ?? 0,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('payroll.salaries')
            ->with('success', 'Instructor salary updated successfully.');
    }

    /**
     * Display instructor salary history.
     */
    public function salaries()
    {
        $salaries = InstructorSalary::with('instructor')
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->paginate(15);

        return view('payroll.salaries', compact('salaries'));
    }

    /**
     * Display the salary creation form.
     */
   public function createSalary()
{
    abort_unless(
        auth()->user()?->role === 'admin',
        403,
        'Only administrators can create instructor salaries.'
    );

    $instructors = Instructor::orderBy('name')->get();

        return view('payroll.salary-create', [
            'instructors' => $instructors,
            'currencies' => self::CURRENCIES,
        ]);
    }

    /**
     * Save a new salary period without destroying salary history.
     *
     * Salary periods must be added in chronological order.
     */
    public function storeSalary(Request $request)
{
    abort_unless(
        auth()->user()?->role === 'admin',
        403,
        'Only administrators can save instructor salaries.'
    );

    $validated = $request->validate([
            'instructor_id' => [
                'required',
                'integer',
                'exists:instructors,id',
            ],
            'basic_salary' => [
                'required',
                'numeric',
                'min:0.01',
                'max:9999999999999.99',
            ],
            'currency' => [
                'required',
                Rule::in(self::CURRENCIES),
            ],
            'allowances' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999999.99',
            ],
            'deductions' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999999.99',
            ],
            'effective_from' => [
                'required',
                'date',
            ],
            'effective_to' => [
                'nullable',
                'date',
                'after_or_equal:effective_from',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $start = Carbon::parse($validated['effective_from'])
            ->startOfDay();

        $end = !empty($validated['effective_to'])
            ? Carbon::parse($validated['effective_to'])->startOfDay()
            : null;

        /*
         * Prevent a salary whose period ends before it starts.
         */
        $totalDue = round(
            (float) $validated['basic_salary']
            + (float) ($validated['allowances'] ?? 0)
            - (float) ($validated['deductions'] ?? 0),
            2
        );

        if ($totalDue < 0) {
            throw ValidationException::withMessages([
                'deductions' => 'Deductions cannot exceed the combined basic salary and allowances.',
            ]);
        }

        DB::transaction(function () use (
            $validated,
            $start,
            $end
        ) {
            /*
             * This implementation preserves chronological salary history.
             * Add the next salary after the latest existing salary start.
             * Existing future-dated records are never silently overwritten.
             */
            $futureOrSame = InstructorSalary::where(
                'instructor_id',
                $validated['instructor_id']
            )
                ->whereDate('effective_from', '>=', $start->toDateString())
                ->lockForUpdate()
                ->exists();

            if ($futureOrSame) {
                throw ValidationException::withMessages([
                    'effective_from' => 'A salary already starts on or after this date. Choose a later date or review the existing salary history first.',
                ]);
            }

            $previous = InstructorSalary::where(
                'instructor_id',
                $validated['instructor_id']
            )
                ->orderByDesc('effective_from')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            /*
             * Close the previous open or overlapping period the day before
             * the new salary begins. Do not alter existing payroll snapshots.
             */
            if ($previous) {
                $previousEnd = $start->copy()->subDay();

                $previousAlreadyEndsEarlier = $previous->effective_to
                    && Carbon::parse($previous->effective_to)
                        ->lt($previousEnd);

                if (!$previousAlreadyEndsEarlier) {
                    if (Carbon::parse($previous->effective_from)
                        ->gte($start)) {
                        throw ValidationException::withMessages([
                            'effective_from' => 'The new salary date must be later than the existing salary start date.',
                        ]);
                    }

                    $previous->effective_to = $previousEnd->toDateString();
                    $previous->is_active = false;
                    $previous->save();
                }
            }

            InstructorSalary::create([
                'instructor_id' => $validated['instructor_id'],
                'basic_salary' => $validated['basic_salary'],
                'currency' => $validated['currency'],
                'allowances' => $validated['allowances'] ?? 0,
                'deductions' => $validated['deductions'] ?? 0,
                'effective_from' => $start->toDateString(),
                'effective_to' => $end?->toDateString(),
                'is_active' => true,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('payroll.salaries')
            ->with('success', 'Instructor salary saved successfully.');
    }    /**
     * Display the monthly payroll generation form.
     */
    public function generateForm()
    {
        return view('payroll.generate', [
            'year' => now()->year,
            'month' => now()->month,
        ]);
    }

    /**
     * Generate payroll for the selected month and year.
     *
     * Selects the salary effective on the first day of the month.
     * Existing payroll records are never overwritten.
     */
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'year' => [
                'required',
                'integer',
                'min:2000',
                'max:2100',
            ],
            'month' => [
                'required',
                'integer',
                'between:1,12',
            ],
        ]);

        $periodStart = Carbon::create(
            (int) $validated['year'],
            (int) $validated['month'],
            1
        )->startOfMonth();

        $periodStartDate = $periodStart->toDateString();

        $created = 0;

        DB::transaction(function () use (
            $validated,
            $periodStartDate,
            &$created
        ) {
            /*
             * Do not filter by is_active here: historical salary records
             * may be inactive now but valid for a past payroll month.
             */
            $salaries = InstructorSalary::whereDate(
                'effective_from',
                '<=',
                $periodStartDate
            )
                ->where(function ($query) use ($periodStartDate) {
                    $query->whereNull('effective_to')
                        ->orWhereDate(
                            'effective_to',
                            '>=',
                            $periodStartDate
                        );
                })
                ->orderBy('instructor_id')
                ->orderByDesc('effective_from')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->get()
                ->unique('instructor_id');

            foreach ($salaries as $salary) {
                $totalDue = round(
                    (float) $salary->basic_salary
                    + (float) $salary->allowances
                    - (float) $salary->deductions,
                    2
                );

                if ($totalDue < 0) {
                    throw ValidationException::withMessages([
                        'month' => "Deductions exceed the salary for instructor ID {$salary->instructor_id}.",
                    ]);
                }

                /*
                 * The database unique constraint is an additional
                 * safeguard against duplicate instructor-period records.
                 */
                $record = PayrollRecord::firstOrCreate(
                    [
                        'instructor_id' => $salary->instructor_id,
                        'payroll_year' => (int) $validated['year'],
                        'payroll_month' => (int) $validated['month'],
                    ],
                    [
                        'instructor_salary_id' => $salary->id,
                        'currency' => $salary->currency,
                        'basic_salary' => $salary->basic_salary,
                        'allowances' => $salary->allowances,
                        'deductions' => $salary->deductions,
                        'total_due' => $totalDue,
                        'total_paid' => 0,
                        'balance_due' => $totalDue,
                        'status' => $totalDue <= 0 ? 'paid' : 'pending',
                    ]
                );

                if ($record->wasRecentlyCreated) {
                    $created++;
                }
            }
        });

        $message = $created > 0
            ? "{$created} payroll record(s) generated successfully."
            : 'No new payroll records were generated. Check that salaries are effective on the first day of the selected month, or that payroll has not already been generated.';

        return redirect()
            ->route('payroll.index')
            ->with('success', $message);
    }

    /**
     * Display a payroll record and its payment history.
     */
    public function show(PayrollRecord $payrollRecord)
    {
        $payrollRecord->load([
            'instructor',
            'instructorSalary',
            'payments.recordedBy',
        ]);

        return view('payroll.show', compact('payrollRecord'));
    }

    /**
     * Display the payment form.
     */
    public function recordPaymentForm(PayrollRecord $payrollRecord)
    {
        $payrollRecord->load('instructor');

        if ((float) $payrollRecord->balance_due <= 0) {
            return redirect()
                ->route('payroll.show', $payrollRecord)
                ->with('error', 'This payroll record is already fully paid.');
        }

        return view('payroll.payment-create', compact('payrollRecord'));
    }

    /**
     * Record a full or partial payment.
     */
    public function storePayment(
        Request $request,
        PayrollRecord $payrollRecord
    ) {
        $validated = $request->validate([
            'amount' => [
                'required',
                'numeric',
                'gt:0',
                'max:9999999999999.99',
            ],
            'payment_date' => [
                'required',
                'date',
            ],
                'payment_method' => [
                'required',
                Rule::in([
                    'cash',
                    'bank_transfer',
                    'upi',
                    'mobile_money',
                    'cheque',
                    'other',
                ]),
            ],
            'transaction_reference' => [
                'nullable',
                'string',
                'max:255',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $transaction = DB::transaction(function () use (
            $validated,
            $payrollRecord,
            $request
        ) {
            $record = PayrollRecord::whereKey($payrollRecord->id)
                ->lockForUpdate()
                ->firstOrFail();

            $balance = round((float) $record->balance_due, 2);
            $amount = round((float) $validated['amount'], 2);

            if ($balance <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'This payroll has already been fully paid.',
                ]);
            }

            if ($amount > $balance) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment cannot exceed the outstanding balance of '
                        . number_format($balance, 2)
                        . ' '
                        . $record->currency
                        . '.',
                ]);
            }

            $payment = PaymentTransaction::create([
                'payroll_record_id' => $record->id,
                'recorded_by' => $request->user()->id,
                'receipt_number' => 'PAY-'
                    . now()->format('YmdHis')
                    . '-'
                    . Str::upper(Str::random(6)),
                'amount' => $amount,
                'currency' => $record->currency,
                'payment_date' => $validated['payment_date'],
                'payment_method' => $validated['payment_method'],
                'transaction_reference' =>
                    $validated['transaction_reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $record->total_paid = round(
                (float) $record->total_paid + $amount,
                2
            );

            $record->balance_due = round(
                (float) $record->total_due - (float) $record->total_paid,
                2
            );

            $record->status = $record->balance_due <= 0
                ? 'paid'
                : (
                    $record->total_paid > 0
                        ? 'partially_paid'
                        : 'pending'
                );

            $record->save();

            return $payment;
        });

        return redirect()
            ->route('payroll.receipt', $transaction)
            ->with('success', 'Payment recorded successfully.');
    }    /**
     * Display a payment receipt.
     */
    public function receipt(PaymentTransaction $paymentTransaction)
    {
        $paymentTransaction->load([
            'payrollRecord.instructor',
            'recordedBy',
        ]);

        return view('payroll.receipt', compact('paymentTransaction'));
    }

    /**
     * Download a payment receipt as a PDF document.
     */
    public function downloadReceipt(PaymentTransaction $paymentTransaction)
    {
        $paymentTransaction->load([
            'payrollRecord.instructor',
            'recordedBy',
        ]);

        $pdf = Pdf::loadView(
            'payroll.receipt-pdf',
            compact('paymentTransaction')
        )->setPaper('a4', 'portrait');

return $pdf->download(
    'FacultyDesk-Receipt-'
    . $paymentTransaction->receipt_number
    . '.pdf'
);
}

/**
 * Export filtered financial reports to Excel.
 */
public function exportFinancialReportsExcel(Request $request)
{
    $filters = $request->validate([
        'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
        'month' => ['nullable', 'integer', 'between:1,12'],
        'instructor_id' => [
            'nullable',
            'integer',
            'exists:instructors,id',
        ],
        'currency' => [
            'nullable',
            Rule::in(self::CURRENCIES),
        ],
    ]);

    return Excel::download(
        new FinancialReportExport($filters),
        'FacultyDesk-Financial-Report-'
            . now()->format('Y-m-d_H-i-s')
            . '.xlsx'
    );
}
}