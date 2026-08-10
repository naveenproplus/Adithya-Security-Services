<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Event-sourced credits for salary calculation.
        // Each Present attendance creates a row here (amount = daily_salary × shift units).
        // The monthly summary is computed by summing these credits in the salary period.
        Schema::create('salary_ledger', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('security_employees')->restrictOnDelete();
            $table->date('date');
            $table->enum('type', ['attendance']); // source of the credit
            $table->decimal('amount', 10, 2); // daily_salary × shift units
            $table->decimal('rate_snapshot', 10, 2); // the rate used (non-retroactive)
            $table->decimal('quantity_snapshot', 5, 2)->default(1); // shift units (1 or 2)
            $table->string('salary_period'); // e.g. "2026-06" or "2026-06-26_2026-07-25"
            $table->timestamps();

            $table->unique(['employee_id', 'date', 'type']);
            $table->index(['employee_id', 'salary_period']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_ledger');
    }
};
