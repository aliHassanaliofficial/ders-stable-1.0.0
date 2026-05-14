<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->datetime('visited_at');
            $table->text('chief_complaint')->nullable();
            $table->text('diagnosis')->nullable();
            $table->longText('clinical_notes')->nullable();
            $table->date('follow_up_date')->nullable();
            $table->boolean('is_follow_up')->default(false);
            $table->string('status', 20)->default('open')->comment('open, completed, pending_results');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['doctor_id', 'visited_at']);
            $table->index(['patient_id', 'visited_at']);
            $table->index('status');
        });

        Schema::create('medications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->constrained()->cascadeOnDelete();
            $table->string('name', 200)->comment('Drug name — generic or brand');
            $table->string('dosage', 100)->nullable()->comment('e.g. 500mg, 10ml');
            $table->string('route', 50)->nullable()->comment('oral, IV, topical, inhaled, etc.');
            $table->string('frequency', 100)->nullable()->comment('e.g. twice daily, every 8 hours');
            $table->string('duration', 80)->nullable()->comment('e.g. 7 days, until finished');
            $table->text('instructions')->nullable()->comment('Take with food, avoid sunlight, etc.');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['visit_id', 'sort_order']);
        });

        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20)->comment('lab, imaging, xray, specialist, other');
            $table->text('description')->nullable();
            $table->string('destination', 200)->nullable();
            $table->string('status', 20)->default('pending')->comment('pending, results_received, completed');
            $table->text('result_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20)->default('other')->comment('xray, lab_result, other');
            $table->string('original_name', 255);
            $table->string('disk_path', 500)->comment('Storage path — never exposed directly');
            $table->string('mime_type', 100)->nullable();
            $table->unsignedInteger('size_bytes')->nullable();
            $table->string('caption', 300)->nullable();
            $table->timestamps();

            $table->index('visit_id');
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event', 100)->comment('Dot-notation: patient.deleted, visit.created');
            $table->string('auditable_type', 100)->nullable();
            $table->unsignedBigInteger('auditable_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->json('metadata')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['auditable_type', 'auditable_id']);
            $table->index('event');
            $table->index('doctor_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('attachments');
        Schema::dropIfExists('referrals');
        Schema::dropIfExists('medications');
        Schema::dropIfExists('visits');
    }
};
