<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('security_employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete();
            $table->foreignId('agent_id')->constrained('agents')->restrictOnDelete(); // denormalized from company
            $table->string('name');
            $table->string('mobile', 20)->nullable();
            $table->string('photo')->nullable();
            $table->text('address')->nullable();
            $table->string('id_proof_type')->nullable(); // Aadhaar, PAN, etc.
            $table->string('id_proof_file')->nullable();
            $table->decimal('daily_salary', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('security_employees');
    }
};
