<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Requirement #8: login accepts email OR phone. Phone is the durable unique
 * identifier (mandatory, not nullable) because many stakeholders (fans,
 * guests, players) will not have an email address. Email remains supported
 * and unique when present, but is nullable.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Identity
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone', 20)->unique(); // E.164 format, e.g. +2507XXXXXXXX
            $table->string('email')->nullable()->unique();
            $table->string('password');
            $table->string('national_id', 30)->nullable()->unique();
            $table->date('date_of_birth')->nullable();
            $table->foreignId('gender_id')->nullable()->constrained('genders')->nullOnDelete();

            // Base role (see §2.1 of architecture plan) — FK, not enum
            $table->foreignId('base_role_id')->constrained('base_roles')->restrictOnDelete();

            // Address (DB-driven lookups, not free text where possible)
            $table->foreignId('district_id')->nullable()->constrained('districts')->nullOnDelete();
            $table->string('sector')->nullable();
            $table->string('cell')->nullable();
            $table->string('village')->nullable();

            // Verification / status
            $table->timestamp('phone_verified_at')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->foreignId('account_status_id')->constrained('account_statuses')->restrictOnDelete();

            // Preferences
            $table->foreignId('preferred_language_id')->nullable()->constrained('languages')->nullOnDelete();
            $table->string('profile_photo_path')->nullable();

            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            // Requirement #8: reset must work via phone (OTP) or email (link)
            $table->string('identifier')->primary(); // phone or email
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
