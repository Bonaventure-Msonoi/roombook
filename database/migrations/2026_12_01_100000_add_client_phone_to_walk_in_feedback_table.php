<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('walk_in_feedback', function (Blueprint $table) {
            $table->string('client_phone', 30)->nullable()->after('client_email');
        });
    }

    public function down(): void
    {
        Schema::table('walk_in_feedback', function (Blueprint $table) {
            $table->dropColumn('client_phone');
        });
    }
};