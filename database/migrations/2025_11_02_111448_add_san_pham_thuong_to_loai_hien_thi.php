<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Thêm giá trị 'san_pham_thuong' vào column loai_hien_thi
     * Các giá trị: 'ban_chay', 'goi_y', 'ca_hai', 'san_pham_thuong'
     */
    public function up(): void
    {
        // MySQL không support ALTER COLUMN enum trực tiếp, phải dùng raw SQL
        DB::statement("ALTER TABLE products MODIFY loai_hien_thi VARCHAR(50) DEFAULT 'san_pham_thuong'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rollback về string type cũ
        DB::statement("ALTER TABLE products MODIFY loai_hien_thi VARCHAR(50) DEFAULT 'ban_chay'");
    }
};
