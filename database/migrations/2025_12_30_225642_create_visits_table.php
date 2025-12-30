<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->string('visit_id', 20)->unique();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->dateTime('visit_date');
            $table->enum('payment_mode', ['cash', 'mpesa', 'insurance']);
            $table->string('insurance_provider')->nullable();
            $table->string('insurance_number')->nullable();
            $table->string('insurance_member_name')->nullable();
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->enum('status', ['pending', 'in_progress', 'completed', 'discharged'])->default('pending');
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
