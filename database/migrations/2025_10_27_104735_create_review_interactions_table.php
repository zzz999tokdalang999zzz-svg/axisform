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
        Schema::create('review_interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('review_id')->constrained()->onDelete('cascade');
            $table->string('ip_address')->nullable();
            $table->enum('type', ['like', 'dislike', 'report']);
            $table->text('report_reason')->nullable();
            $table->timestamps();
            
            // Một user chỉ có thể like/dislike/report một review một lần
            $table->unique(['user_id', 'review_id', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('review_interactions');
    }
};
