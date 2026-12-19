<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('talent_visibility_consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->boolean('company_visible')->default(false);
            $table->json('visible_sections')->nullable();
            $table->string('consent_version')->nullable();
            $table->timestamp('granted_at')->nullable();
            $table->timestamp('withdrawn_at')->nullable();
            $table->timestamps();
        });

        Schema::create('talent_contact_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->boolean('invitations_allowed')->default(false);
            $table->boolean('messages_allowed')->default(false);
            $table->timestamps();
        });

        Schema::table('talent_contact_requests', function (Blueprint $table) {
            $table->string('type')->default('message');
            $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->string('idempotency_key')->nullable();
            $table->unique(['organization_id', 'idempotency_key']);
        });
    }

    public function down(): void
    {
        Schema::table('talent_contact_requests', function (Blueprint $table) {
            $table->dropUnique(['organization_id', 'idempotency_key']);
            $table->dropConstrainedForeignId('project_id');
            $table->dropColumn(['type', 'idempotency_key']);
        });
        Schema::dropIfExists('talent_contact_preferences');
        Schema::dropIfExists('talent_visibility_consents');
    }
};
