<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** M08 — Conflict Resolution Organ (Const. Art. 21; Internal Rules Art. 91-95). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cro_dispute_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // membership, financial, sporting, governance, other
            $table->string('name_en');
            $table->timestamps();
        });

        Schema::create('cro_case_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // submitted, under_review, hearing_scheduled, resolved, appealed, closed
            $table->string('name_en');
            $table->timestamps();
        });

        Schema::create('cro_cases', function (Blueprint $table) {
            $table->id();
            $table->string('case_number', 30)->unique(); // e.g. CRO-2026-001
            $table->foreignId('dispute_type_id')->constrained('cro_dispute_types')->restrictOnDelete();
            $table->foreignId('complainant_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('respondent_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('summary');
            $table->date('filed_at');
            $table->dateTime('hearing_scheduled_at')->nullable();
            $table->text('decision')->nullable();
            $table->date('decided_at')->nullable();
            $table->foreignId('status_id')->constrained('cro_case_statuses')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cro_cases');
        Schema::dropIfExists('cro_case_statuses');
        Schema::dropIfExists('cro_dispute_types');
    }
};
