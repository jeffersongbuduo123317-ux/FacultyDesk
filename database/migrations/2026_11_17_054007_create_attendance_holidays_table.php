<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_holidays', function (Blueprint $table) {
            $table->id();

            $table->string('holiday_name');
            $table->date('holiday_date')->unique();

            $table->text('description')->nullable();

            $table->timestamps();

            $table->index('holiday_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_holidays');
    }
};
