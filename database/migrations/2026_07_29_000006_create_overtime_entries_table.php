<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('overtime_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('security_employees')->restrictOnDelete();
            $table->foreignId('agent_id')->constrained('agents')->restrictOnDelete();
            $table->date('date');
            $table->decimal('hours', 5, 2); // e.g. 2.5 hours
            $table->timestamps();

            // One overtime entry per employee per day
            $table->unique(['employee_id', 'date']);
            $table->index(['agent_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('overtime_entries');
    }
};
