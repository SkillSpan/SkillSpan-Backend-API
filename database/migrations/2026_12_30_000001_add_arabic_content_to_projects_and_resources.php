<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('title_ar')->nullable();
            $table->text('description_ar')->nullable();
            $table->text('objectives_ar')->nullable();
            $table->json('learning_outcomes_ar')->nullable();
        });
        Schema::table('project_roles', function (Blueprint $table) {
            $table->string('title_ar')->nullable();
            $table->text('description_ar')->nullable();
        });
        Schema::table('learning_resources', function (Blueprint $table) {
            $table->string('title_ar')->nullable();
            $table->text('prerequisites_ar')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('learning_resources', fn (Blueprint $table) => $table->dropColumn(['title_ar', 'prerequisites_ar']));
        Schema::table('project_roles', fn (Blueprint $table) => $table->dropColumn(['title_ar', 'description_ar']));
        Schema::table('projects', fn (Blueprint $table) => $table->dropColumn(['title_ar', 'description_ar', 'objectives_ar', 'learning_outcomes_ar']));
    }
};
