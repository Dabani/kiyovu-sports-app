<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** M07 — Audit Organ (Const. Art. 45-48; Internal Rules Art. 88-90). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_finding_severities', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique(); // low, medium, high, critical
            $table->string('name_en');
            $table->timestamps();
        });

        Schema::create('audit_finding_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique(); // open, in_progress, resolved, closed
            $table->string('name_en');
            $table->timestamps();
        });

        Schema::create('audit_cycles', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // e.g. "FY2026 Annual Financial Audit"
            $table->date('period_start');
            $table->date('period_end');
            $table->text('scope')->nullable();
            $table->foreignId('lead_auditor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('report_issued_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('audit_findings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('audit_cycle_id')->constrained('audit_cycles')->cascadeOnDelete();
            $table->string('reference', 30); // e.g. AF-2026-001
            $table->text('finding');
            $table->foreignId('severity_id')->constrained('audit_finding_severities')->restrictOnDelete();
            $table->text('recommendation')->nullable();
            $table->foreignId('responsible_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('due_date')->nullable();
            $table->foreignId('status_id')->constrained('audit_finding_statuses')->restrictOnDelete();
            $table->text('resolution_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_findings');
        Schema::dropIfExists('audit_cycles');
        Schema::dropIfExists('audit_finding_statuses');
        Schema::dropIfExists('audit_finding_severities');
    }
};
