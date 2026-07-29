<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * M03 — Honorary Membership & Honorary College (Const. Art. 20-24, 55-56;
 * Internal Rules Art. 35-43). Honorary members are conferred the title
 * (not applied for) and hold consultative voice only.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('honorary_status_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // active, revoked
            $table->string('name_en');
            $table->string('name_fr')->nullable();
            $table->string('name_rw')->nullable();
            $table->timestamps();
        });

        // Form HON-001/002: Honorary Membership Register
        Schema::create('honorary_memberships', function (Blueprint $table) {
            $table->id();
            $table->string('form_code', 20)->default('HON-001');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('citation'); // reason/contribution justifying the honor
            $table->date('conferred_at');
            $table->foreignId('conferred_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('honorary_status_type_id')->constrained('honorary_status_types')->restrictOnDelete();
            $table->date('revoked_at')->nullable();
            $table->text('revocation_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('honorary_memberships');
        Schema::dropIfExists('honorary_status_types');
    }
};
