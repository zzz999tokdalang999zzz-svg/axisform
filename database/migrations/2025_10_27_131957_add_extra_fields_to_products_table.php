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
            $table->decimal('gia_goc', 15, 2)->nullable()->after('gia')->comment('Giá gốc trước khi giảm');
            $table->integer('sold_count')->default(0)->after('so_luong')->comment('Số lượng đã bán');
            $table->decimal('rating_avg', 3, 2)->default(0)->after('sold_count')->comment('Điểm đánh giá trung bình');
            $table->integer('rating_count')->default(0)->after('rating_avg')->comment('Số lượng đánh giá');
            $table->boolean('is_new')->default(false)->after('rating_count')->comment('Sản phẩm mới');
            $table->boolean('free_ship')->default(false)->after('is_new')->comment('Miễn phí vận chuyển');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['gia_goc', 'sold_count', 'rating_avg', 'rating_count', 'is_new', 'free_ship']);
        });
    }
};
