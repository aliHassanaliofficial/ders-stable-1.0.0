<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('specialization')->default('General Practitioner');
            $table->string('clinic_name')->nullable();
            $table->string('clinic_id')->nullable()->comment('Maps to ClinicOS doctor ID');
            $table->boolean('has_xray')->default(false)->comment('Whether doctor performs in-room X-rays');
            $table->string('remember_token', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
