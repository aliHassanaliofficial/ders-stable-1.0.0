<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->string('mrn')->unique()->comment('Medical Record Number');
            $table->string('name');
            $table->date('date_of_birth')->nullable();
            $table->string('gender', 10)->nullable()->comment('male, female, other');
            $table->string('phone', 30)->nullable();
            $table->string('blood_type', 5)->nullable();
            $table->text('known_allergies')->nullable()->comment('Critical: checked on every prescription');
            $table->text('chronic_conditions')->nullable()->comment('Persistent conditions across all visits');
            $table->string('national_id')->nullable();
            $table->string('address')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['doctor_id', 'is_active']);
            $table->index('phone');
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
