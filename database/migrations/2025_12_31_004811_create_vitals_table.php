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
        Schema::create('vitals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('visit_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->cascadeOnDelete();

            // Blood Pressure
            $table->integer('blood_pressure_systolic')->nullable();
            $table->integer('blood_pressure_diastolic')->nullable();

            // Other Vitals
            $table->integer('heart_rate')->nullable()->comment('Pulse in beats per minute');
            $table->decimal('temperature', 4, 1)->nullable()->comment('Temperature in Celsius');
            $table->integer('respiratory_rate')->nullable()->comment('Breaths per minute');
            $table->integer('oxygen_saturation')->nullable()->comment('SpO2 percentage');

            // Body Measurements
            $table->decimal('weight', 5, 2)->nullable()->comment('Weight in kg');
            $table->decimal('height', 5, 2)->nullable()->comment('Height in cm');
            $table->decimal('bmi', 4, 2)->nullable()->comment('Body Mass Index');

            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vitals');
    }
};
