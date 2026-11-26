<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_members', function (Blueprint $table) {
            $table->id();

            $table->string('employee_code', 50)->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();

            $table->string('department');
            $table->string('designation');

            $table->date('joining_date');
            $table->string('status', 20)->default('active');

            $table->string('photo_path')->nullable();

            $table->timestamps();

            $table->index('department');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_members');
    }
};
