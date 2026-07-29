<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * M02 — Membership Management (Const. Art. 10-26; Internal Rules Art. 14-22).
 * Founder and Adherent members together form "Effective Members" with equal
 * rights (Art. 10-13); admission runs through an application/review process.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membership_categories', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // founder, adherent
            $table->string('name_en');
            $table->string('name_fr')->nullable();
            $table->string('name_rw')->nullable();
            $table->string('constitution_reference')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('membership_status_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // pending, active, resigned, expelled, suspended
            $table->string('name_en');
            $table->string('name_fr')->nullable();
            $table->string('name_rw')->nullable();
            $table->timestamps();
        });

        // Form MEM-001: Membership Application
        Schema::create('membership_applications', function (Blueprint $table) {
            $table->id();
            $table->string('form_code', 20)->default('MEM-001');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('membership_category_id')->constrained('membership_categories')->restrictOnDelete();
            $table->text('motivation_statement')->nullable();
            $table->foreignId('sponsor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('membership_status_type_id')->constrained('membership_status_types')->restrictOnDelete();
            $table->date('submitted_at');
            $table->date('decided_at')->nullable();
            $table->foreignId('decided_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('decision_notes')->nullable();
            $table->timestamps();
        });

        // Form MEM-002/003: Member Registry — the approved, active membership record
        Schema::create('member_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('membership_number', 30)->unique();
            $table->foreignId('membership_category_id')->constrained('membership_categories')->restrictOnDelete();
            $table->foreignId('membership_status_type_id')->constrained('membership_status_types')->restrictOnDelete();
            $table->foreignId('membership_application_id')->nullable()->constrained('membership_applications')->nullOnDelete();
            $table->date('joined_at');
            $table->date('resigned_at')->nullable();
            $table->text('resignation_reason')->nullable();
            $table->boolean('fee_exempt')->default(false); // Const. Art. 26 exemptions
            $table->text('fee_exemption_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_profiles');
        Schema::dropIfExists('membership_applications');
        Schema::dropIfExists('membership_status_types');
        Schema::dropIfExists('membership_categories');
    }
};
