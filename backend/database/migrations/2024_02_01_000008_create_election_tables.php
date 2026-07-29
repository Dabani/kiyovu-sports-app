<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** M11 — Electoral Commission & Elections (Internal Rules Art. 64-75). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('election_cycle_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // announced, nomination_open, voting_open, closed, results_certified
            $table->string('name_en');
            $table->timestamps();
        });

        Schema::create('candidate_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // nominated, approved, withdrawn, elected, not_elected
            $table->string('name_en');
            $table->timestamps();
        });

        // Form ELEC-001: Election Cycle Announcement
        Schema::create('election_cycles', function (Blueprint $table) {
            $table->id();
            $table->string('form_code', 20)->default('ELEC-001');
            $table->foreignId('organizational_position_id')->constrained('organizational_positions')->restrictOnDelete();
            $table->string('title'); // e.g. "2026 Executive Organ Elections — President"
            $table->date('nomination_opens_at');
            $table->date('nomination_closes_at');
            $table->date('voting_at');
            $table->foreignId('status_id')->constrained('election_cycle_statuses')->restrictOnDelete();
            $table->foreignId('managed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        // Form ELEC-002/003: Candidacy Declaration
        Schema::create('election_candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_cycle_id')->constrained('election_cycles')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('manifesto')->nullable();
            $table->foreignId('status_id')->constrained('candidate_statuses')->restrictOnDelete();
            $table->timestamps();
            $table->unique(['election_cycle_id', 'user_id'], 'election_candidate_unique');
        });

        // Form ELEC-004/005: Results Certification
        Schema::create('election_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_candidate_id')->constrained('election_candidates')->cascadeOnDelete();
            $table->unsignedInteger('votes_received')->default(0);
            $table->boolean('is_winner')->default(false);
            $table->foreignId('certified_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('certified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('election_results');
        Schema::dropIfExists('election_candidates');
        Schema::dropIfExists('election_cycles');
        Schema::dropIfExists('candidate_statuses');
        Schema::dropIfExists('election_cycle_statuses');
    }
};
