<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('revenue_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('client_label')->nullable(); // e.g. "XYZ Corp Q2 Invoice"
            $table->date('date');
            $table->string('salary_period')->nullable(); // associate to a period for P&L
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('salary_period');
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revenue_entries');
    }
};
