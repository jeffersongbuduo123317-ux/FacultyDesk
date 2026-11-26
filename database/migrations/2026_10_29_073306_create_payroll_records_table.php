<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('instructor_id')
                ->constrained('instructors')
                ->restrictOnDelete();

            $table->foreignId('instructor_salary_id')
                ->nullable()
                ->constrained('instructor_salaries')
                ->nullOnDelete();

            $table->unsignedSmallInteger('payroll_year');
            $table->unsignedTinyInteger('payroll_month');

            $table->string('currency', 3);
            $table->decimal('basic_salary', 15, 2);
            $table->decimal('allowances', 15, 2)->default(0);
            $table->decimal('deductions', 15, 2)->default(0);
            $table->decimal('total_due', 15, 2);

            $table->decimal('total_paid', 15, 2)->default(0);
            $table->decimal('balance_due', 15, 2);

            $table->string('status', 20)->default('pending');
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(
                ['instructor_id', 'payroll_year', 'payroll_month'],
                'payroll_instructor_period_unique'
            );

            $table->index(['payroll_year', 'payroll_month', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_records');
    }
};
