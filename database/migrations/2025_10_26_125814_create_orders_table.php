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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('order_number')->unique();
            
            // Thông tin khách hàng
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone', 20);
            
            // Địa chỉ giao hàng
            $table->text('shipping_address');
            $table->string('shipping_province');
            $table->string('shipping_district');
            $table->string('shipping_ward');
            
            // Thông tin đơn hàng
            $table->decimal('subtotal', 12, 2); // Tạm tính
            $table->decimal('shipping_fee', 10, 2)->default(0); // Phí vận chuyển
            $table->decimal('discount', 10, 2)->default(0); // Giảm giá
            $table->decimal('total', 12, 2); // Tổng cộng
            
            // Thanh toán & vận chuyển
            $table->enum('payment_method', ['bank_transfer', 'pos', 'vnpay', 'momo', 'cod'])->default('cod');
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
            
            // Trạng thái đơn hàng
            $table->enum('status', [
                'pending',      // Chờ xác nhận
                'confirmed',    // Đã xác nhận
                'processing',   // Đang xử lý
                'shipping',     // Đang giao hàng
                'delivered',    // Đã giao hàng
                'completed',    // Hoàn thành
                'cancelled',    // Đã hủy
                'refunded'      // Đã hoàn tiền
            ])->default('pending');
            
            // Ghi chú
            $table->text('customer_note')->nullable();
            $table->text('admin_note')->nullable();
            
            // Thời gian
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index('order_number');
            $table->index('user_id');
            $table->index('status');
            $table->index('payment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
