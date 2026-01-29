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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            
            // Foreign keys
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            
            // Review content
            $table->integer('rating')->unsigned(); // 1-5 sao
            $table->text('comment')->nullable();
            $table->json('images')->nullable(); // Mảng ảnh đánh giá
            
            // Status & moderation
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('approved');
            $table->text('admin_note')->nullable(); // Ghi chú từ admin
            
            // Timestamps
            $table->timestamps();
            
            // Indexes
            $table->index('user_id');
            $table->index('product_id');
            $table->index('order_id');
            $table->index('status');
            $table->index('rating');
            
            // Unique: 1 user chỉ review 1 product 1 lần trong 1 order
            $table->unique(['user_id', 'product_id', 'order_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
