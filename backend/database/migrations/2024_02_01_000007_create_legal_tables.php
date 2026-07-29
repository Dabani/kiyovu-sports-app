<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** M10 — Legal Commission Case Management (Internal Rules Art. 102-113). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_case_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // contract_review, litigation, regulatory, ip, employment, other
            $table->string('name_en');
            $table->timestamps();
        });

        Schema::create('legal_case_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // open, in_review, awaiting_decision, closed
            $table->string('name_en');
            $table->timestamps();
        });

        Schema::create('legal_cases', function (Blueprint $table) {
            $table->id();
            $table->string('form_code', 20)->default('LEG-001');
            $table->string('case_reference', 30)->unique(); // e.g. LEG-2026-001
            $table->foreignId('case_type_id')->constrained('legal_case_types')->restrictOnDelete();
            $table->string('title');
            $table->text('description');
            $table->foreignId('assigned_to_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('external_counsel')->nullable();
            $table->date('opened_at');
            $table->date('closed_at')->nullable();
            $table->text('outcome')->nullable();
            $table->foreignId('status_id')->constrained('legal_case_statuses')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_cases');
        Schema::dropIfExists('legal_case_statuses');
        Schema::dropIfExists('legal_case_types');
    }
};
