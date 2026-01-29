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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Mã coupon (VD: SALE10, NEWCUSTOMER)
            $table->string('description')->nullable(); // Mô tả
            $table->enum('type', ['percent', 'fixed'])->default('percent'); // Loại: % hoặc cố định
            $table->decimal('value', 10, 2); // Giá trị giảm (10% hoặc 50000đ)
            $table->decimal('min_order_amount', 12, 2)->default(0); // Đơn tối thiểu
            $table->decimal('max_discount_amount', 12, 2)->nullable(); // Giảm tối đa (cho type=percent)
            $table->integer('max_uses')->nullable(); // Số lần dùng tối đa (null = không giới hạn)
            $table->integer('used_count')->default(0); // Đã dùng bao nhiêu lần
            $table->integer('max_uses_per_user')->default(1); // Mỗi user dùng tối đa bao nhiêu lần
            $table->boolean('is_active')->default(true); // Còn hiệu lực không
            $table->timestamp('starts_at')->nullable(); // Bắt đầu từ lúc nào
            $table->timestamp('expires_at')->nullable(); // Hết hạn lúc nào
            $table->timestamps();

            // Indexes
            $table->index('code');
            $table->index('is_active');
            $table->index('expires_at');
        });

        // Bảng lưu lịch sử sử dụng coupon
        Schema::create('coupon_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coupon_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->decimal('discount_amount', 12, 2); // Số tiền đã giảm
            $table->timestamps();

            // Indexes
            $table->index(['coupon_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupon_usages');
        Schema::dropIfExists('coupons');
    }
};
