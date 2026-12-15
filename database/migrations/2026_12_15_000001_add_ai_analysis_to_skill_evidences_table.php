<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('skill_evidences', 'ai_analysis')) {
            return;
        }

        Schema::table('skill_evidences', function (Blueprint $table) {
            $table->json('ai_analysis')
                ->nullable()
                ->after('description');
            $table->timestamp('ai_analyzed_at')
                ->nullable()
                ->after('ai_analysis');
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('skill_evidences', 'ai_analysis')) {
            return;
        }

        Schema::table('skill_evidences', function (Blueprint $table) {
            $table->dropColumn(['ai_analysis', 'ai_analyzed_at']);
        });
    }
};
