<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operational_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->string('category'); // e.g. Rent, Transport, Miscellaneous
            $table->decimal('amount', 12, 2);
            $table->date('date');
            $table->string('salary_period')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('salary_period');
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operational_expenses');
    }
};
