<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('security_employees')->restrictOnDelete();
            $table->foreignId('agent_id')->constrained('agents')->restrictOnDelete(); // agent who marked it
            $table->date('date');
            $table->enum('status', ['present', 'absent']);
            $table->enum('shift', ['day', 'night', 'both'])->nullable();
            $table->timestamps();

            // One attendance record per employee per day
            $table->unique(['employee_id', 'date']);
            $table->index(['agent_id', 'date']);
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
