<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * §2.2 of the architecture plan: every named seat in the Constitution /
 * Internal Rules (President, Treasurer, Audit Organ Member, Commission
 * President — Financial Sustainability, HR Committee Member, Club Secretary,
 * Financial Director, ...) is a row in `organizational_positions`, each with
 * a default term length and a default permission bundle. The Super Admin (or
 * appointing organ) then activates/deactivates a specific position for a
 * specific user via `user_positions` — this is the dynamic on/off switch
 * requested instead of a large fixed role list.
 */
return new class extends Migration
{
    public function up(): void
    {
        // What kind of organizational unit a position belongs to
        // (organ, board, commission, hq_department, honorary_college, committee)
        Schema::create('organizational_unit_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name_en');
            $table->string('name_fr')->nullable();
            $table->string('name_rw')->nullable();
            $table->timestamps();
        });

        // The specific organs/commissions/departments themselves
        // (General Assembly, Board of Directors, Executive Organ, Audit Organ,
        // Conflict Resolution Organ, each of the 6 Permanent Commissions +
        // additional ones, Legal Commission, Electoral Commission,
        // HR Committee, Honorary College, each HQ department)
        Schema::create('organizational_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizational_unit_type_id')
                ->constrained('organizational_unit_types')->restrictOnDelete();
            $table->string('name_en');
            $table->string('name_fr')->nullable();
            $table->string('name_rw')->nullable();
            $table->string('constitution_reference')->nullable(); // e.g. "Const. Art. 54"
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('organizational_positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizational_unit_id')
                ->constrained('organizational_units')->restrictOnDelete();
            $table->string('title_en'); // "President", "Treasurer", "Commission President"
            $table->string('title_fr')->nullable();
            $table->string('title_rw')->nullable();
            $table->string('constitution_reference')->nullable(); // e.g. "Const. Art. 38(1)"
            $table->unsignedTinyInteger('default_term_years')->nullable(); // 5, 3, ...
            $table->boolean('is_renewable')->default(true);
            $table->unsignedTinyInteger('max_renewals')->nullable(); // e.g. 1 ("renewable once")
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Which permissions a position grants by default
        Schema::create('organizational_position_permissions', function (Blueprint $table) {
            $table->id();
            // NOTE: the auto-generated FK name for this column
            // ("organizational_position_permissions_organizational_position_id_foreign")
            // is 72 characters, which exceeds MySQL's 64-character identifier
            // limit (error 1059). We give it an explicit, short name instead.
            $table->foreignId('organizational_position_id')
                ->constrained(
                    table: 'organizational_positions',
                    indexName: 'org_position_permissions_position_id_foreign'
                )
                ->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(
                ['organizational_position_id', 'permission_id'],
                'org_position_permission_unique'
            );
        });

        // Position statuses (active, expired, revoked, pending_approval) — DB table, not enum
        Schema::create('position_assignment_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name_en');
            $table->string('name_fr')->nullable();
            $table->string('name_rw')->nullable();
            $table->timestamps();
        });

        // The actual toggle: assigns a position to a user for a term
        Schema::create('user_positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('organizational_position_id')
                ->constrained('organizational_positions')->restrictOnDelete();
            $table->date('start_date');
            $table->date('end_date')->nullable(); // null = open-ended until manually ended
            $table->foreignId('status_id')->constrained('position_assignment_statuses')->restrictOnDelete();
            $table->unsignedTinyInteger('renewal_count')->default(0);
            $table->foreignId('assigned_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Per-user permission overrides (grant or revoke a single permission
        // without creating a whole new position) — the "activate any specific
        // task" escape hatch requested.
        Schema::create('user_permission_overrides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->boolean('is_granted'); // true = grant, false = explicit revoke
            $table->foreignId('granted_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('effective_from')->nullable();
            $table->date('effective_to')->nullable();
            $table->text('reason')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'permission_id'], 'user_permission_override_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_permission_overrides');
        Schema::dropIfExists('user_positions');
        Schema::dropIfExists('position_assignment_statuses');
        Schema::dropIfExists('organizational_position_permissions');
        Schema::dropIfExists('organizational_positions');
        Schema::dropIfExists('organizational_units');
        Schema::dropIfExists('organizational_unit_types');
    }
};
