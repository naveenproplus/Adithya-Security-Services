<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salary_deductions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('security_employees')->restrictOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->decimal('amount', 10, 2);
            $table->string('reason');
            $table->string('salary_period'); // period the deduction applies to
            $table->timestamps();

            $table->index(['employee_id', 'salary_period']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_deductions');
    }
};
