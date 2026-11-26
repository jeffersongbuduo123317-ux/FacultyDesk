<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_leaves', function (Blueprint $table) {
            $table->id();

            // Leave applicant: instructor or administrative staff
            $table->foreignId('instructor_id')
                ->nullable()
                ->constrained('instructors')
                ->restrictOnDelete();

            $table->foreignId('staff_member_id')
                ->nullable()
                ->constrained('staff_members')
                ->restrictOnDelete();

            $table->string('leave_type', 30);
            // annual, sick, casual, emergency

            $table->date('start_date');
            $table->date('end_date');

            $table->text('reason');

            // pending, approved, rejected
            $table->string('status', 20)->default('pending');

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('approved_at')->nullable();

            $table->text('decision_notes')->nullable();

            $table->timestamps();

            $table->index(['start_date', 'end_date']);
            $table->index('status');
        });

        // Exactly one applicant must be specified.
        // SQLite does not support ADD CONSTRAINT using ALTER TABLE.
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("
                ALTER TABLE attendance_leaves
                ADD CONSTRAINT attendance_leave_employee_check
                CHECK (
                    (instructor_id IS NOT NULL AND staff_member_id IS NULL)
                    OR
                    (instructor_id IS NULL AND staff_member_id IS NOT NULL)
                )
            ");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_leaves');
    }
};
