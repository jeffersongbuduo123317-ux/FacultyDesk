<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PayrollRecord extends Model
{
    protected $fillable = [
        'instructor_id',
        'instructor_salary_id',
        'payroll_year',
        'payroll_month',
        'currency',
        'basic_salary',
        'allowances',
        'deductions',
        'total_due',
        'total_paid',
        'balance_due',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'payroll_year' => 'integer',
            'payroll_month' => 'integer',
            'basic_salary' => 'decimal:2',
            'allowances' => 'decimal:2',
            'deductions' => 'decimal:2',
            'total_due' => 'decimal:2',
            'total_paid' => 'decimal:2',
            'balance_due' => 'decimal:2',
        ];
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class);
    }

    public function instructorSalary(): BelongsTo
    {
        return $this->belongsTo(InstructorSalary::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    public function recordedStatus(): string
    {
        if ((float) $this->balance_due <= 0) {
            return 'paid';
        }

        if ((float) $this->total_paid > 0) {
            return 'partially_paid';
        }

        return 'pending';
    }
}
