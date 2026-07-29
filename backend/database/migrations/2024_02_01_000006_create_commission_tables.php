<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * M09 — Permanent Commissions & Work Plans (Const. Art. 54; Internal Rules
 * Art. 96-101). Commission meetings/minutes reuse the shared
 * governance_meetings tables (organizational_unit_id = the commission);
 * this migration adds the annual work-plan artifact specific to
 * commissions (Form COMM-001/002).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_plan_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // draft, submitted, approved, in_progress, completed
            $table->string('name_en');
            $table->timestamps();
        });

        Schema::create('commission_work_plans', function (Blueprint $table) {
            $table->id();
            $table->string('form_code', 20)->default('COMM-001');
            $table->foreignId('organizational_unit_id')->constrained('organizational_units')->restrictOnDelete();
            $table->unsignedSmallInteger('year');
            $table->text('objectives');
            $table->text('key_activities')->nullable();
            $table->decimal('budget_estimate', 14, 2)->nullable();
            $table->foreignId('submitted_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('approved_at')->nullable();
            $table->foreignId('status_id')->constrained('work_plan_statuses')->restrictOnDelete();
            $table->text('progress_notes')->nullable(); // Form COMM-002 progress reporting, rolled in here
            $table->timestamps();
            $table->unique(['organizational_unit_id', 'year'], 'commission_work_plan_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commission_work_plans');
        Schema::dropIfExists('work_plan_statuses');
    }
};
