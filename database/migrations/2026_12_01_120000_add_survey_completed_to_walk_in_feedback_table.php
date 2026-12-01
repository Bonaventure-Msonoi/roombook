<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('walk_in_feedback', function (Blueprint $table) {
            $table->boolean('survey_completed')->default(true)->after('visited_at');
        });

        Schema::table('walk_in_feedback', function (Blueprint $table) {
            $table->unsignedTinyInteger('recommend_score')->nullable()->change();
            $table->text('rating_reason')->nullable()->change();
            $table->unsignedTinyInteger('satisfaction_level')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('walk_in_feedback', function (Blueprint $table) {
            $table->unsignedTinyInteger('recommend_score')->nullable(false)->change();
            $table->text('rating_reason')->nullable(false)->change();
            $table->unsignedTinyInteger('satisfaction_level')->nullable(false)->change();
            $table->dropColumn('survey_completed');
        });
    }
};