<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monthly_salary_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('security_employees')->restrictOnDelete();
            $table->string('salary_period'); // e.g. "2026-06" or custom label
            $table->date('period_start');
            $table->date('period_end');
            $table->unsignedSmallInteger('total_working_days');
            $table->unsignedSmallInteger('present_days')->default(0);
            $table->unsignedSmallInteger('absent_days')->default(0);
            $table->decimal('total_extra_hours', 7, 2)->default(0);
            $table->decimal('gross_salary', 10, 2)->default(0);
            $table->decimal('total_advances', 10, 2)->default(0);
            $table->decimal('total_deductions', 10, 2)->default(0);
            $table->decimal('net_payable', 10, 2)->default(0);
            $table->boolean('is_finalized')->default(false); // locks agent editing when true
            $table->timestamps();

            $table->unique(['employee_id', 'salary_period']);
            $table->index('salary_period');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monthly_salary_summaries');
    }
};
