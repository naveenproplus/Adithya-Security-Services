<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Stores the rate history for each employee. Rate changes are non-retroactive —
        // a new row is inserted with effective_from = today, leaving old rows intact.
        Schema::create('employee_salary_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('security_employees')->restrictOnDelete();
            $table->decimal('daily_salary', 10, 2);
            $table->decimal('extra_hour_rate', 10, 2);
            $table->date('effective_from');
            $table->timestamps();

            $table->index(['employee_id', 'effective_from']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_salary_rates');
    }
};
