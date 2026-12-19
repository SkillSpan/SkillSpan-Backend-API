<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recommendations', function (Blueprint $table) {
            $table->unsignedInteger('engine_rank')->nullable();
            $table->json('matched_skills')->nullable();
            $table->json('gaps')->nullable();
            $table->json('engine_configuration')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('recommendations', fn (Blueprint $table) => $table->dropColumn([
            'engine_rank', 'matched_skills', 'gaps', 'engine_configuration',
        ]));
    }
};
