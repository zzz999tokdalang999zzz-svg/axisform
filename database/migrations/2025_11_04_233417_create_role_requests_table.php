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
        Schema::create('role_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Thông tin yêu cầu
            $table->enum('requested_role', ['seller', 'partner', 'affiliate']);
            $table->text('reason'); // Lý do xin quyền (min 100 chars)
            $table->text('business_info')->nullable(); // Thông tin kinh doanh (optional)
            
            // Xác thực danh tính
            $table->string('id_card_number', 20); // CCCD/Passport
            $table->string('id_card_front')->nullable(); // Ảnh CCCD mặt trước
            $table->string('id_card_back')->nullable(); // Ảnh CCCD mặt sau
            $table->string('phone_verified', 20); // SĐT đã xác thực OTP
            
            // Business verification (cho Seller/Partner)
            $table->string('business_license')->nullable(); // Giấy phép ĐKKD
            $table->string('tax_code', 20)->nullable(); // Mã số thuế
            $table->string('business_address')->nullable();
            $table->string('business_phone', 20)->nullable();
            
            // Trạng thái
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_note')->nullable(); // Ghi chú từ admin (lý do reject)
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null'); // Admin đã duyệt
            $table->timestamp('reviewed_at')->nullable();
            
            // Anti-spam tracking
            $table->ipAddress('ip_address');
            $table->integer('attempt_count')->default(1); // Số lần thử
            
            $table->timestamps();
            
            // Indexes
            $table->index(['user_id', 'status']);
            $table->index('status');
            $table->index('created_at');
            $table->index('ip_address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_requests');
    }
};
