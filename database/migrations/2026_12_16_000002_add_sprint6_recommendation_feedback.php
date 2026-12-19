<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recommendations', function (Blueprint $table) {
            $table->string('status')->default('generated');
            $table->timestamp('suppressed_until')->nullable();
            $table->timestamp('expires_at')->nullable();
        });
        Schema::create('recommendation_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recommendation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('event_type');
            $table->string('version');
            $table->string('idempotency_key');
            $table->json('metadata')->nullable();
            $table->timestamp('occurred_at');
            $table->timestamps();
            $table->unique(['user_id', 'idempotency_key']);
        });
        Schema::create('recommendation_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recommendation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('version');
            $table->string('category');
            $table->text('comment')->nullable();
            $table->string('idempotency_key');
            $table->string('status')->default('pending');
            $table->timestamps();
            $table->unique(['user_id', 'idempotency_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommendation_reports');
        Schema::dropIfExists('recommendation_events');
        Schema::table('recommendations', fn (Blueprint $table) => $table->dropColumn(['status', 'suppressed_until', 'expires_at']));
    }
};
