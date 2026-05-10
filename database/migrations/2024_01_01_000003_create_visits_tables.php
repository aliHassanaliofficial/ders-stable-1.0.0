<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── Visits ────────────────────────────────────────────────────────────
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->datetime('visited_at');
            $table->text('chief_complaint')->nullable()->comment("Patient's primary complaint in their own words");
            $table->text('diagnosis')->nullable()->comment("Doctor's clinical diagnosis");
            $table->longText('clinical_notes')->nullable()->comment('Vitals, exam findings, observations');
            $table->date('follow_up_date')->nullable();
            $table->boolean('is_follow_up')->default(false)->comment('True if triggered by a previous referral/follow-up');
            $table->enum('status', ['open', 'completed', 'pending_results'])->default('open');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['doctor_id', 'visited_at']);
            $table->index(['patient_id', 'visited_at']);
            $table->index('status');
        });

        // ── Medications ───────────────────────────────────────────────────────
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

        // ── Referrals ─────────────────────────────────────────────────────────
        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['lab', 'imaging', 'xray', 'specialist', 'other']);
            $table->text('description')->nullable()->comment('What test / what to check for');
            $table->string('destination', 200)->nullable()->comment('Lab name or specialist clinic');
            $table->enum('status', ['pending', 'results_received', 'completed'])->default('pending');
            $table->text('result_notes')->nullable()->comment('Doctor notes after receiving results');
            $table->timestamps();
        });

        // ── Attachments ───────────────────────────────────────────────────────
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['xray', 'lab_result', 'other'])->default('other');
            $table->string('original_name', 255);
            $table->string('disk_path', 500)->comment('Storage path — never exposed directly');
            $table->string('mime_type', 100)->nullable();
            $table->unsignedInteger('size_bytes')->nullable();
            $table->string('caption', 300)->nullable()->comment('Optional doctor annotation');
            $table->timestamps();

            $table->index('visit_id');
        });

        // ── Audit Logs ────────────────────────────────────────────────────────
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
