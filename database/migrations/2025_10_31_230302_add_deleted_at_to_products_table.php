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
        Schema::table('products', function (Blueprint $table) {
            $table->softDeletes(); // Thêm cột deleted_at (TIMESTAMP NULL)
            $table->string('deleted_by')->nullable(); // Lưu ai đã xóa (optional)
            $table->text('delete_reason')->nullable(); // Lý do xóa (optional)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropSoftDeletes(); // Xóa cột deleted_at
            $table->dropColumn(['deleted_by', 'delete_reason']);
        });
    }
};
