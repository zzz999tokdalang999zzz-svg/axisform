<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->integer('likes_count')->default(0)->after('status');
            $table->integer('dislikes_count')->default(0)->after('likes_count');
            $table->integer('reports_count')->default(0)->after('dislikes_count');
            $table->text('report_reasons')->nullable()->after('reports_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn(['likes_count', 'dislikes_count', 'reports_count', 'report_reasons']);
        });
    }
};
