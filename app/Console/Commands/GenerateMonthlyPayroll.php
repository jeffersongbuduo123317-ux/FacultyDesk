<?php

namespace App\Console\Commands;

use App\Models\InstructorSalary;
use App\Models\PayrollRecord;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class GenerateMonthlyPayroll extends Command
{
    protected $signature = 'app:generate-monthly-payroll';

    protected $description = 'Generate monthly payroll for all eligible instructors';

    public function handle(): int
    {
      $payrollDate = now('Asia/Kolkata');

$year = $payrollDate->year;
$month = $payrollDate->month;

$created = 0;
$skipped = 0;

$periodStartDate = $payrollDate
    ->copy()
    ->startOfMonth()
    ->toDateString();

        $this->info("Generating payroll for {$year}-" . sprintf('%02d', $month));

        try {
            DB::transaction(function () use (
                $year,
                $month,
                $periodStartDate,
                &$created,
                &$skipped
            ) {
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
                        throw new RuntimeException(
                            "Deductions exceed salary for instructor ID {$salary->instructor_id}."
                        );
                    }

                    $record = PayrollRecord::firstOrCreate(
                        [
                            'instructor_id' => $salary->instructor_id,
                            'payroll_year' => $year,
                            'payroll_month' => $month,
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
                    } else {
                        $skipped++;
                    }
                }
            });

            $this->info("New payroll records created: {$created}");
            $this->info("Existing records preserved: {$skipped}");
            $this->info('Monthly payroll process completed successfully.');

            return self::SUCCESS;

        } catch (\Throwable $exception) {
            report($exception);

            $this->error('Payroll generation failed: ' . $exception->getMessage());

            return self::FAILURE;
        }
    }
}
