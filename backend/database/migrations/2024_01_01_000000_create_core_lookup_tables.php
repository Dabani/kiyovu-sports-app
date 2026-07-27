<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Requirement #4: every dropdown/checkbox list is its own DB table, never an
 * enum or JSON blob. This migration creates the small, foundational lookup
 * tables that the users table itself depends on. Domain-specific lookups
 * (membership categories, commission types, disciplinary sanction types,
 * season-ticket tiers, partnership tiers, etc.) are created inside their
 * owning module's migration bundle (Bundle 2 onward) rather than here.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---- Base roles (§2.1 of the architecture plan) -------------------
        Schema::create('base_roles', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // super_admin, executive, board, commission, personnel, technical_staff, member, external
            $table->string('name_en');
            $table->string('name_fr')->nullable();
            $table->string('name_rw')->nullable();
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // ---- Genders --------------------------------------------------------
        Schema::create('genders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('name_en');
            $table->string('name_fr')->nullable();
            $table->string('name_rw')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // ---- Account statuses -----------------------------------------------
        Schema::create('account_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // pending, active, suspended, deactivated
            $table->string('name_en');
            $table->string('name_fr')->nullable();
            $table->string('name_rw')->nullable();
            $table->boolean('allows_login')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // ---- Languages (drives multi-language capability, requirement #10) --
        Schema::create('languages', function (Blueprint $table) {
            $table->id();
            $table->string('code', 5)->unique(); // en, fr, rw
            $table->string('name_native');
            $table->string('name_en');
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // ---- Districts (Rwanda administrative divisions, top level used) ----
        Schema::create('districts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('province')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('districts');
        Schema::dropIfExists('languages');
        Schema::dropIfExists('account_statuses');
        Schema::dropIfExists('genders');
        Schema::dropIfExists('base_roles');
    }
};
