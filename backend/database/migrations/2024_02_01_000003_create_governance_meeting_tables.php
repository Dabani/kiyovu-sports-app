<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Governance meetings are structurally identical across organs (General
 * Assembly — Const. Art. 28-34/IR Art. 44-58; Board — Const. Art. 35-37/IR
 * Art. 59-63; Executive Organ — Const. Art. 38-43/IR Art. 76-87; Permanent
 * Commissions — IR Art. 96-101): a scheduled session with an agenda,
 * attendance, minutes, and resolutions. Rather than four near-identical
 * table sets, one generic set is used, disambiguated by
 * `organizational_unit_id` (which organ/commission — see Bundle 0's
 * organizational_units table) and `meeting_type_id`.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meeting_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // ordinary, extraordinary
            $table->string('name_en');
            $table->string('name_fr')->nullable();
            $table->string('name_rw')->nullable();
            $table->timestamps();
        });

        Schema::create('meeting_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // scheduled, held, cancelled, postponed
            $table->string('name_en');
            $table->timestamps();
        });

        Schema::create('attendance_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // present, absent, excused, represented
            $table->string('name_en');
            $table->timestamps();
        });

        Schema::create('resolution_outcome_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // adopted, rejected, deferred
            $table->string('name_en');
            $table->timestamps();
        });

        Schema::create('governance_meetings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizational_unit_id')->constrained('organizational_units')->restrictOnDelete();
            $table->foreignId('meeting_type_id')->constrained('meeting_types')->restrictOnDelete();
            $table->string('title');
            $table->dateTime('scheduled_at');
            $table->string('location')->nullable();
            $table->text('agenda')->nullable(); // rich text (Tiptap on the frontend)
            $table->unsignedSmallInteger('quorum_required_percent')->nullable();
            $table->boolean('quorum_met')->nullable();
            $table->text('minutes')->nullable(); // rich text
            $table->foreignId('status_id')->constrained('meeting_statuses')->restrictOnDelete();
            $table->foreignId('convened_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('governance_meeting_attendees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('governance_meeting_id')->constrained('governance_meetings')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('attendance_status_id')->constrained('attendance_statuses')->restrictOnDelete();
            $table->foreignId('represented_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['governance_meeting_id', 'user_id'], 'meeting_attendee_unique');
        });

        Schema::create('governance_resolutions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('governance_meeting_id')->constrained('governance_meetings')->cascadeOnDelete();
            $table->text('resolution_text');
            $table->unsignedInteger('votes_for')->default(0);
            $table->unsignedInteger('votes_against')->default(0);
            $table->unsignedInteger('votes_abstain')->default(0);
            $table->foreignId('outcome_status_id')->constrained('resolution_outcome_statuses')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('governance_resolutions');
        Schema::dropIfExists('governance_meeting_attendees');
        Schema::dropIfExists('governance_meetings');
        Schema::dropIfExists('resolution_outcome_statuses');
        Schema::dropIfExists('attendance_statuses');
        Schema::dropIfExists('meeting_statuses');
        Schema::dropIfExists('meeting_types');
    }
};
