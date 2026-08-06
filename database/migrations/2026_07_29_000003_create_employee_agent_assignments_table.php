<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tracks the full history of which agent managed a given employee and when.
        // The currently active assignment has effective_to = null.
        Schema::create('employee_agent_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('security_employees')->restrictOnDelete();
            $table->foreignId('agent_id')->constrained('agents')->restrictOnDelete();
            $table->date('effective_from');
            $table->date('effective_to')->nullable(); // null = current assignment
            $table->timestamps();

            $table->index(['employee_id', 'effective_to']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_agent_assignments');
    }
};
