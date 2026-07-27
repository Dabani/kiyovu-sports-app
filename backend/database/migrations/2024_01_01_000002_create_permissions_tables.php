<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Registry of the 42 modules (§3 of the architecture plan) so
        // permissions, menu items, and reporting all reference one source
        // of truth instead of hard-coded strings.
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique(); // M01, M02, ...
            $table->string('name_en');
            $table->string('name_fr')->nullable();
            $table->string('name_rw')->nullable();
            $table->string('icon')->nullable();
            $table->string('route_path')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Granular permissions: one row per (module, action) pair, e.g.
        // M02.view, M02.create, M02.edit, M02.delete, M02.export, M02.approve
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->string('action', 20); // view, create, edit, delete, export, approve, print
            $table->string('code', 40)->unique(); // e.g. M02.create
            $table->string('description')->nullable();
            $table->timestamps();
        });

        // Default permission bundle granted by each base role
        Schema::create('base_role_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('base_role_id')->constrained('base_roles')->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['base_role_id', 'permission_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('base_role_permissions');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('modules');
    }
};
