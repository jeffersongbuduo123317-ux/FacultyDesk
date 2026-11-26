<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('payroll_record_id')
                ->constrained('payroll_records')
                ->restrictOnDelete();

            $table->foreignId('recorded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('receipt_number', 50)->unique();
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3);

            $table->date('payment_date');
            $table->string('payment_method', 30);
            $table->string('transaction_reference')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['payment_date', 'payment_method']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
