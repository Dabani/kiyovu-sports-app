<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Requirement #10: multi-language dashboard. UI strings are keyed and
        // translated here rather than hard-coded, so Super Admin can add/edit
        // translations (including Kinyarwanda) without a code deploy.
        Schema::create('translations', function (Blueprint $table) {
            $table->id();
            $table->string('group', 60); // e.g. "nav", "membership", "validation"
            $table->string('key', 150);
            $table->foreignId('language_id')->constrained('languages')->cascadeOnDelete();
            $table->text('value');
            $table->timestamps();
            $table->unique(['group', 'key', 'language_id']);
        });

        // Notification channels (email, sms, in_app) — DB table, not enum
        Schema::create('notification_channels', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name_en');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Notification templates (per event, per channel, per language)
        Schema::create('notification_templates', function (Blueprint $table) {
            $table->id();
            $table->string('event_code', 60); // e.g. member_application_submitted
            $table->foreignId('notification_channel_id')->constrained('notification_channels')->cascadeOnDelete();
            $table->foreignId('language_id')->constrained('languages')->cascadeOnDelete();
            $table->string('subject')->nullable(); // email only
            $table->text('body'); // supports {{placeholders}}
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(
                ['event_code', 'notification_channel_id', 'language_id'],
                'notif_template_unique'
            );
        });

        // Notification statuses (queued, sent, delivered, failed) — DB table
        Schema::create('notification_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name_en');
            $table->timestamps();
        });

        // Log of every notification actually sent — provider-agnostic
        // (works for Brevo email today, any other provider tomorrow)
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('notification_channel_id')->constrained('notification_channels')->restrictOnDelete();
            $table->string('event_code', 60);
            $table->string('recipient'); // email address or phone number actually used
            $table->string('subject')->nullable();
            $table->text('body');
            $table->foreignId('status_id')->constrained('notification_statuses')->restrictOnDelete();
            $table->string('provider', 40)->nullable(); // brevo, africastalking
            $table->string('provider_reference')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
        Schema::dropIfExists('notification_statuses');
        Schema::dropIfExists('notification_templates');
        Schema::dropIfExists('notification_channels');
        Schema::dropIfExists('translations');
    }
};
