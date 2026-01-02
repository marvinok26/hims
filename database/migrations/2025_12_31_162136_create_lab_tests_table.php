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
        Schema::create('lab_tests', function (Blueprint $table) {
            $table->id();
            $table->string('test_code')->unique();
            $table->string('test_name');
            $table->string('category');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('sample_type')->nullable(); // Blood, Urine, Stool, etc.
            $table->integer('turnaround_time')->nullable(); // in hours
            $table->string('unit_of_measure')->nullable(); // mg/dL, mmol/L, etc.
            $table->string('normal_range_min')->nullable();
            $table->string('normal_range_max')->nullable();
            $table->text('normal_range_text')->nullable(); // For complex ranges
            $table->text('preparation_instructions')->nullable();
            $table->text('sample_requirements')->nullable();
            $table->boolean('requires_fasting')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_tests');
    }
};
