<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();

            // Instructor or administrative staff member
            $table->foreignId('instructor_id')
                ->nullable()
                ->constrained('instructors')
                ->restrictOnDelete();

            $table->foreignId('staff_member_id')
                ->nullable()
                ->constrained('staff_members')
                ->restrictOnDelete();

            $table->date('attendance_date');

            // present, absent, late, half_day, on_leave
            $table->string('status', 20);

            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();

            $table->text('remarks')->nullable();

            // User who recorded the attendance
            $table->foreignId('recorded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            // Prevent duplicate daily attendance
            $table->unique(
                ['instructor_id', 'attendance_date'],
                'attendance_instructor_date_unique'
            );

            $table->unique(
                ['staff_member_id', 'attendance_date'],
                'attendance_staff_date_unique'
            );

            $table->index(['attendance_date', 'status']);
        });

        // Exactly one employee reference must be provided.
        // SQLite does not support ADD CONSTRAINT using ALTER TABLE.
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("
                ALTER TABLE attendance_records
                ADD CONSTRAINT attendance_employee_type_check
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
        Schema::dropIfExists('attendance_records');
    }
};
