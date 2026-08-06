<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('advances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('security_employees')->restrictOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete(); // admin user
            $table->decimal('amount', 10, 2);
            $table->date('date');
            $table->string('salary_period'); // e.g. "2026-06" — period it will be deducted from
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['employee_id', 'salary_period']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('advances');
    }
};
